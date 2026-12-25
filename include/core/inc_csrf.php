<?php
/*------begin------ This protection code was suggested by Luki R. luki@karet.org ---- */
if (isset($_SERVER['SCRIPT_NAME']) && stristr($_SERVER['SCRIPT_NAME'],'inc_csrf.php'))
	die('<meta http-equiv="refresh" content="0; url=../">');
/*------end------*/
/**
 * CSRF protection (security Stage 4).
 *
 * One token per session (not per form: hospital workflow uses the
 * back button, multiple tabs and long-lived forms). The token is
 * generated with random_bytes(), stored only in the server-side
 * session, compared with hash_equals(), and rotated on login and
 * on typed-password pass-page authentication.
 *
 * Enforcement is central, in inc_environment_global.php right after
 * the session starts:
 *  - every POST request must carry the token (hidden form field
 *    care2x_csrf_token, or X-CSRF-Token header for AJAX);
 *  - destructive GET actions (mode/action = delete, del, cancel,
 *    appt_cancel, remove, deactivate) must carry it as a query
 *    parameter. appt_cancel is built by JS string concatenation
 *    ("...&mode=appt_cancel&nr="+nr); the injector appends the
 *    token right after the mode value, so the JS-built URL stays
 *    valid: ...&mode=appt_cancel&care2x_csrf_token=...&nr=...
 *
 * Form coverage is also central: an output-buffer filter inserts
 * the hidden field into every rendered <form method="post"> (this
 * covers PHP-echoed forms and Smarty templates alike, including
 * file-upload forms) and appends the token to rendered destructive
 * GET links. The filter only touches HTML responses; PDF, image,
 * download and plain-text responses pass through unchanged.
 * csrf_field() / csrf_token() remain available for code that
 * builds forms or AJAX parameters explicitly.
 *
 * Documented exemptions (machine endpoints with their own
 * credential check, which may have no browser session):
 *  - modules/hxp/server.php, person.php, encounter.php (XML-RPC),
 *    but only when the operator opted in with
 *    define('CARE2X_ENABLE_HXP', true) in inc_init_main.php
 *    (Stage 6: HXP is disabled by default; on the System_Admin
 *    session path the token is required like everywhere else)
 *  - modules/fotolab/uploadfoto.php (userid/keyword + area check)
 * The installer does not load the environment bootstrap and is
 * guarded separately (Phase 1 installer guard).
 */

if(!function_exists('care2x_csrf_token')){
	function care2x_csrf_token(){
		if(session_status()!==PHP_SESSION_ACTIVE) return '';
		if(empty($_SESSION['sess_csrf_token'])
			|| !is_string($_SESSION['sess_csrf_token'])
			|| strlen($_SESSION['sess_csrf_token'])<32){
			$_SESSION['sess_csrf_token']=bin2hex(random_bytes(32));
		}
		return $_SESSION['sess_csrf_token'];
	}
}

if(!function_exists('care2x_csrf_rotate')){
	# Fresh token after authentication (login, pass-page password).
	# Open tabs with old forms will get the friendly 403 page and
	# can reload; that is the accepted cost of rotation.
	function care2x_csrf_rotate(){
		if(session_status()!==PHP_SESSION_ACTIVE) return '';
		$_SESSION['sess_csrf_token']=bin2hex(random_bytes(32));
		return $_SESSION['sess_csrf_token'];
	}
}

if(!function_exists('csrf_token')){
	function csrf_token(){
		return care2x_csrf_token();
	}
}

if(!function_exists('csrf_field')){
	function csrf_field(){
		return '<input type="hidden" name="care2x_csrf_token" value="'
			.htmlspecialchars(care2x_csrf_token(),ENT_QUOTES,'UTF-8').'">';
	}
}

if(!function_exists('care2x_csrf_exempt')){
	function care2x_csrf_exempt(){
		$script=isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '';
		$script=str_replace('\\','/',$script);
		$exempt=array('/modules/fotolab/uploadfoto.php');
		if(defined('CARE2X_ENABLE_HXP') && CARE2X_ENABLE_HXP===true){
			$exempt[]='/modules/hxp/server.php';
			$exempt[]='/modules/hxp/person.php';
			$exempt[]='/modules/hxp/encounter.php';
		}
		foreach($exempt as $suffix){
			if(substr($script,-strlen($suffix))===$suffix) return true;
		}
		return false;
	}
}

if(!function_exists('care2x_csrf_valid')){
	function care2x_csrf_valid($supplied){
		$expected=care2x_csrf_token();
		return $expected!=='' && is_string($supplied) && $supplied!==''
			&& hash_equals($expected,$supplied);
	}
}

if(!function_exists('care2x_csrf_reject')){
	function care2x_csrf_reject(){
		if(!headers_sent()){
			http_response_code(403);
			header('Content-Type: text/html; charset=UTF-8');
		}
		$is_ajax=isset($_SERVER['HTTP_X_REQUESTED_WITH'])
			&& strtolower($_SERVER['HTTP_X_REQUESTED_WITH'])==='xmlhttprequest';
		if($is_ajax){
			echo 'CSRF token missing or invalid. Reload the page and try again.';
			exit;
		}
		echo '<!DOCTYPE html><html><head><title>Request blocked</title></head><body>'
			.'<h2>Request blocked</h2>'
			.'<p>This form could not be verified, so nothing was saved. '
			.'This usually happens when a page was left open across a login '
			.'or logout, or the form was submitted from another site.</p>'
			.'<p>Go back, reload the page, and submit again. '
			.'If you were entering data, check whether it was already saved '
			.'before re-entering it.</p>'
			.'</body></html>';
		exit;
	}
}

if(!function_exists('care2x_csrf_enforce')){
	function care2x_csrf_enforce(){
		if(session_status()!==PHP_SESSION_ACTIVE) return;
		if(care2x_csrf_exempt()) return;
		$method=isset($_SERVER['REQUEST_METHOD'])
			? strtoupper($_SERVER['REQUEST_METHOD']) : 'GET';
		if($method==='POST'){
			$supplied=null;
			if(isset($_POST['care2x_csrf_token'])){
				$supplied=$_POST['care2x_csrf_token'];
			}elseif(isset($_SERVER['HTTP_X_CSRF_TOKEN'])){
				$supplied=$_SERVER['HTTP_X_CSRF_TOKEN'];
			}
			if(!care2x_csrf_valid($supplied)) care2x_csrf_reject();
			return;
		}
		if($method==='GET'){
			$destructive=array('delete','del','cancel','appt_cancel','remove','deactivate');
			foreach(array('mode','action') as $param){
				if(isset($_GET[$param]) && is_string($_GET[$param])
					&& in_array(strtolower($_GET[$param]),$destructive,true)){
					$supplied=isset($_GET['care2x_csrf_token'])
						? $_GET['care2x_csrf_token'] : null;
					if(!care2x_csrf_valid($supplied)) care2x_csrf_reject();
					return;
				}
			}
		}
	}
}

if(!function_exists('care2x_csrf_inject')){
	# Output-buffer filter: insert the hidden token field into
	# every POST form and append the token to destructive GET
	# links. HTML responses only.
	function care2x_csrf_inject($buffer){
		if(!is_string($buffer) || $buffer==='') return $buffer;
		if(strpos($buffer,'<form')===false
			&& strpos($buffer,'<FORM')===false
			&& stripos($buffer,'mode=delete')===false
			&& stripos($buffer,'mode=cancel')===false
			&& stripos($buffer,'mode=appt_cancel')===false
			&& stripos($buffer,'mode=remove')===false
			&& stripos($buffer,'action=delete')===false){
			return $buffer;
		}
		foreach(headers_list() as $header){
			if(stripos($header,'Content-Type:')===0){
				$type=strtolower(trim(substr($header,13)));
				if(strpos($type,'text/html')!==0
					&& strpos($type,'application/xhtml')!==0){
					return $buffer;
				}
			}
			if(stripos($header,'Content-Disposition:')===0
				&& stripos($header,'attachment')!==false){
				return $buffer;
			}
		}
		if(strncmp($buffer,'%PDF',4)===0) return $buffer;
		$token=care2x_csrf_token();
		if($token==='') return $buffer;
		$field='<input type="hidden" name="care2x_csrf_token" value="'
			.htmlspecialchars($token,ENT_QUOTES,'UTF-8').'">';
		$buffer=preg_replace_callback(
			'/<form\b[^>]*>/i',
			function($matches) use ($field){
				if(preg_match('/\bmethod\s*=\s*(?:"post"|\'post\'|post\b)/i',$matches[0])){
					return $matches[0].$field;
				}
				return $matches[0];
			},
			$buffer
		);
		$buffer=preg_replace(
			'/([?&](?:mode|action)=(?:delete|del|cancel|appt_cancel|remove|deactivate))(?![a-z_])/i',
			'$1&care2x_csrf_token='.$token,
			$buffer
		);
		return $buffer;
	}
}

if(!function_exists('care2x_require_csrf_token')){
	# Stage 5 nursing: GET-navigation state changers that cannot
	# become POST forms without rewriting their JS popup flows
	# (bed admit/lock, bed/ward transfer, duty-list add) must
	# carry the session CSRF token as a query parameter. The
	# nursing pages that build those URLs append it explicitly;
	# the verb names (newdata) are not added to the central
	# destructive list because other modules use mode=newdata as
	# a plain display redirect target.
	function care2x_require_csrf_token(){
		$supplied=isset($_GET['care2x_csrf_token'])
			? $_GET['care2x_csrf_token'] : null;
		if(!care2x_csrf_valid($supplied)) care2x_csrf_reject();
	}
}

if(!function_exists('care2x_require_post_for_modes')){
	# Stage 5 GET write-gate: state-changing handlers reached via a
	# mode parameter (save/forcesave/create/update/newdata) must be
	# POST. Legitimate forms for these modes are all method="post"
	# (CSRF token enforced centrally above); a GET carrying such a
	# mode is rejected before any write. Session-state navigation
	# GETs (show/select/new/paginate/search) are not gated.
	# $mode is passed explicitly because pages derive it from the
	# request extract; pass a synthetic value for flag-style
	# triggers (e.g. forcesave=1) as well.
	function care2x_require_post_for_modes($mode,$modes){
		if(!is_string($mode) || !in_array($mode,$modes,true)) return;
		$method=isset($_SERVER['REQUEST_METHOD'])
			? strtoupper($_SERVER['REQUEST_METHOD']) : 'GET';
		if($method==='POST') return;
		if(!headers_sent()){
			http_response_code(405);
			header('Allow: POST');
			header('Content-Type: text/html; charset=UTF-8');
		}
		# Diagnostic line (no patient data): script, method, mode and
		# query key names only, so a wrongly-gated legitimate flow can
		# be identified from a pasted screenshot/text.
		$care2x_diag_script=basename((string)($_SERVER['SCRIPT_NAME'] ?? ''));
		$care2x_diag_keys=implode(',',array_keys($_GET));
		echo '<!DOCTYPE html><html><head><title>Method not allowed</title></head><body>'
			.'<h2>Method not allowed</h2>'
			.'<p>This action saves data and must be submitted from its form, '
			.'so nothing was saved. Go back, reload the page, and submit again.</p>'
			.'<p>Diagnostic: script='.htmlspecialchars($care2x_diag_script,ENT_QUOTES,'UTF-8')
			.' method='.htmlspecialchars($method,ENT_QUOTES,'UTF-8')
			.' mode='.htmlspecialchars((string)$mode,ENT_QUOTES,'UTF-8')
			.' query_keys='.htmlspecialchars($care2x_diag_keys,ENT_QUOTES,'UTF-8').'</p>'
			.'</body></html>';
		exit;
	}
}
