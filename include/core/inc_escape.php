<?php
#
# HTML output escaping (security Stage 5, XSS).
#
# care2x_h() is the single escaping primitive for plain data printed
# into HTML text or double-quoted attribute values. Escape exactly
# once, at the layer that emits the value:
#  - Smarty plain-data variables: {{$var|h}} in the template, raw
#    value at assign time.
#  - Prebuilt HTML fragments (s*/pb* variables, createCssButton()
#    output): escape the inner data where the fragment is built,
#    print the fragment raw.
#  - Never escape LD language labels or builder output as a whole.
# URL parameters additionally need rawurlencode() before care2x_h()
# when they land in an attribute; JavaScript string values need
# json_encode() with the JSON_HEX_* flags instead.
#
if(!function_exists('care2x_like_escape')){
	# Escape LIKE wildcards in a value that will be bound as a
	# parameter (Stage 5 nursing): typed %/_ match literally.
	# MySQL's default LIKE escape character is the backslash.
	function care2x_like_escape($v){
		return addcslashes((string)($v ?? ''),'%_\\');
	}
}
if(!function_exists('care2x_h')){
	function care2x_h($v){
		return htmlspecialchars((string)($v ?? ''), ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8');
	}
}
#
# Open-redirect guard (security Stage 6). This file is required first
# by inc_environment_global.php, so the helpers exist on every page
# that loads the environment, before any header() call. The same
# care2x_is_local_redirect() also lives (function_exists-guarded) in
# inc_session_auth.php for entry points that load that file alone;
# whichever loads first wins and the logic is identical.
#
if(!function_exists('care2x_is_local_redirect')){
	# True only for a local relative redirect target such as
	# "aufnahme_start.php?sid=...&lang=en" or "../main/login.php".
	# Rejects absolute URLs, protocol-relative "//host/...",
	# root-relative "/path", backslashes, whitespace/control
	# characters (incl. CRLF header injection) and scheme-like
	# "javascript:..." values.
	function care2x_is_local_redirect($url){
		if(!is_string($url) || $url==='') return false;
		if(preg_match('/[\x00-\x20\x7f\\\\]/',$url)) return false;
		if($url[0]==='/' || $url[0]==='#') return false;
		if(preg_match('/^[a-z][a-z0-9+.-]*:/i',$url)) return false;
		return true;
	}
}
if(!function_exists('care2x_safe_redirect')){
	# Validate a redirect target that contains request/session-derived
	# data. Returns $url unchanged when it is a local relative target,
	# otherwise the code-constant $fallback (module home / login).
	# A literal space in a query value (e.g. a name) is encoded as
	# %20 instead of rejecting the whole redirect; every other
	# control character, backslash, scheme or leading "//" rejects.
	# The fallback is validated too; an invalid fallback degrades to
	# './' rather than ever emitting an unchecked Location header.
	function care2x_safe_redirect($url,$fallback){
		foreach(array($url,$fallback) as $candidate){
			# Leading/trailing whitespace is never legitimate here:
			# browsers strip it before parsing, which would turn
			# " https://evil" into an absolute URL.
			if(!is_string($candidate) || $candidate===''
				|| $candidate!==trim($candidate)) continue;
			$candidate=str_replace(' ','%20',$candidate);
			if(care2x_is_local_redirect($candidate)) return $candidate;
		}
		return './';
	}
}
#
# Legacy .htm template rendering without eval (security Stage 6).
#
# Template::load() returns the template text wrapped in double
# quotes with backslashes and double quotes escaped, and pages used
# to run eval("echo $tp;") so PHP interpolated $variables in the
# caller's scope. That executes any PHP syntax a template file (or
# data spliced into it) contains. care2x_render_template() performs
# only the variable substitution the templates actually use
# ($var, ${var}, {$var}, $arr[key], $arr['key'], $obj->prop):
# substituted values are inserted verbatim, never re-scanned, and
# undefined variables render as '' (eval warned and printed '').
# Callers pass get_defined_vars() so the lookup scope matches the
# scope eval would have run in.
#
if(!function_exists('care2x_render_template')){
	function care2x_render_template($template,$vars=array()){
		if(!is_string($template) || $template==='') return '';
		if(!is_array($vars)) $vars=array();
		# Undo Template::load()'s quoting: strip the wrapping double
		# quotes and unescape \\ and \" (the only escapes neutralize()
		# produces). Other backslash sequences stay literal, exactly
		# as they did through neutralize()+eval.
		if(strlen($template)>=2 && $template[0]==='"'
			&& substr($template,-1)==='"'){
			$template=substr($template,1,-1);
			$template=preg_replace_callback('/\\\\(.)/s',
				function($m){
					return ($m[1]==='\\' || $m[1]==='"') ? $m[1] : '\\'.$m[1];
				},$template);
		}
		$pattern='/\{\$([A-Za-z_]\w*)((?:\[[^\]]*\]|->[A-Za-z_]\w*)*)\}'
			.'|\$\{([A-Za-z_]\w*)\}'
			.'|\$([A-Za-z_]\w*)((?:\[(?:[A-Za-z_]\w*|\d+|\'[^\']*\'|"[^"]*")\]|->[A-Za-z_]\w*)*)/';
		return preg_replace_callback($pattern,
			function($m) use ($vars){
				$name='';
				$chain='';
				if(isset($m[1]) && $m[1]!==''){ $name=$m[1]; $chain=$m[2] ?? ''; }
				elseif(isset($m[3]) && $m[3]!==''){ $name=$m[3]; }
				elseif(isset($m[4]) && $m[4]!==''){ $name=$m[4]; $chain=$m[5] ?? ''; }
				if($name==='' || !array_key_exists($name,$vars)) return '';
				$value=$vars[$name];
				if($chain!==''){
					preg_match_all('/\[([^\]]*)\]|->([A-Za-z_]\w*)/',$chain,$steps,PREG_SET_ORDER);
					foreach($steps as $step){
						if(isset($step[2]) && $step[2]!==''){
							if(is_object($value) && isset($value->{$step[2]})){
								$value=$value->{$step[2]};
							}else return '';
						}else{
							$key=trim($step[1] ?? '');
							if(strlen($key)>=2
								&& ($key[0]==="'" || $key[0]==='"')
								&& substr($key,-1)===$key[0]){
								$key=substr($key,1,-1);
							}
							if(is_array($value) && array_key_exists($key,$value)){
								$value=$value[$key];
							}elseif(is_object($value) && isset($value->{$key})){
								$value=$value->{$key};
							}else return '';
						}
					}
				}
				if(is_string($value)) return $value;
				if(is_int($value) || is_float($value)) return (string)$value;
				if(is_bool($value)) return $value ? '1' : '';
				if($value===null) return '';
				if(is_array($value)) return 'Array';
				if(is_object($value) && method_exists($value,'__toString')){
					return (string)$value;
				}
				return '';
			},$template);
	}
}
if(!function_exists('care2x_echo_template')){
	function care2x_echo_template($template,$vars=array()){
		echo care2x_render_template($template,$vars);
	}
}
?>
