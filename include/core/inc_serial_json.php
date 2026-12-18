<?php
#
# JSON replacement for PHP serialize()/unserialize() (security Stage 6).
#
# App data that used to be stored PHP-serialized in the database or the
# session (care_users.dept_nr, care_config_user.serial_config_data,
# duty-plan duty_*_txt/duty_*_pnr, prescription companion,
# $_SESSION['sess_serial_buffer']) is now written as JSON with a
# 'json:' marker prefix:
#
#     care2x_serial_encode(array('ha0' => '123'))  ===  'json:{"ha0":"123"}'
#     care2x_serial_encode('0')                    ===  'json:"0"'
#
# The marker cannot collide with a legacy serialize() payload, which
# always starts with a type tag such as 'a:', 's:', 'i:' or 'N;'.
#
# Reads are dual-format so existing rows keep working until they are
# rewritten: care2x_serial_decode() accepts the marked JSON, plain
# JSON objects/arrays/strings, and legacy serialize() payloads (with
# allowed_classes=false, so a stored 'O:...' payload can never trigger
# object injection / __wakeup). Writes are JSON only.
#
# Types: arrays and scalars (string/int/float/bool/null) round-trip
# with their types intact - a numeric string stays a string, an int
# stays an int. Integer array keys are restored recursively on decode
# (JSON object keys are strings). Objects/resources are not supported:
# the app sites only ever stored arrays and scalars.
#
# Loaded centrally by inc_environment_global.php; files that can run
# without it (class_userconfig, class_access, inc_session_auth,
# admin_user_access_edit) require this file directly.
#
if(!function_exists('care2x_serial_restore_int_keys')){
	# Recursively turn canonical integer-string keys ('1', '-3', '0')
	# back into int keys. Non-canonical numeric keys that PHP itself
	# keeps as strings ('01', '+1', ' 1', out-of-range integers) are
	# left untouched, matching serialize()/unserialize() behaviour.
	# Also scrubs __PHP_Incomplete_Class values left by a legacy
	# payload decoded with allowed_classes=false down to null, so no
	# object-shaped value ever reaches callers.
	function care2x_serial_restore_int_keys($data){
		if($data instanceof __PHP_Incomplete_Class) return null;
		if(!is_array($data)) return $data;
		$out=array();
		foreach($data as $key=>$value){
			if(is_string($key) && preg_match('/^-?(0|[1-9][0-9]*)$/',$key)){
				$int_key=(int)$key;
				if((string)$int_key===$key || $key==='-0') $key=$int_key;
			}
			$out[$key]=care2x_serial_restore_int_keys($value);
		}
		return $out;
	}
}
if(!function_exists('care2x_serial_encode')){
	# Encode $data (array or scalar) for storage. Always returns the
	# 'json:' marker plus JSON; never returns a serialize() payload.
	# Invalid UTF-8 bytes (legacy latin1 text) are substituted rather
	# than failing the whole write, and unencodable values (INF/NAN,
	# recursion) degrade to null instead of a corrupt stored string.
	function care2x_serial_encode($data){
		$json=json_encode($data,
			JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_PRESERVE_ZERO_FRACTION|
			JSON_INVALID_UTF8_SUBSTITUTE|JSON_PARTIAL_OUTPUT_ON_ERROR);
		if($json===false) $json='null';
		return 'json:'.$json;
	}
}
if(!function_exists('care2x_serial_decode')){
	# Decode a stored value written by care2x_serial_encode() or by a
	# legacy serialize() call. Empty/garbage input returns $default
	# (false by default, matching unserialize()'s failure value; pass
	# array() where the caller needs an array). A stored boolean false
	# ('json:false' / 'b:0;') decodes to false, not to $default.
	# An already-decoded array/scalar is returned as-is.
	function care2x_serial_decode($raw,$default=false){
		if(is_array($raw)) return $raw;
		if($raw===null) return $default;
		if(!is_string($raw)) return $raw;
		if(trim($raw)==='') return $default;

		# Current format: 'json:' marker + JSON.
		if(strpos($raw,'json:')===0){
			$data=json_decode(substr($raw,5),true);
			if(json_last_error()!==JSON_ERROR_NONE) return $default;
			return care2x_serial_restore_int_keys($data);
		}

		# Plain (unmarked) JSON object/array/string, e.g. a value
		# written by hand or by another tool. A bare scalar such as
		# '0' is deliberately not treated as JSON: it is a plain
		# stored string, not an encoded one, so it falls through to
		# $default and callers that accept plain values handle it.
		$first=substr(ltrim($raw),0,1);
		if($first==='{' || $first==='[' || $first==='"'){
			$data=json_decode($raw,true);
			if(json_last_error()===JSON_ERROR_NONE){
				return care2x_serial_restore_int_keys($data);
			}
			return $default;
		}

		# Legacy serialize() payload. Only attempt unserialize() on
		# something that actually looks like one, and never allow
		# classes: stored data must not instantiate objects.
		if(preg_match('/^(?:[asidbOCrR]:|N;)/',$raw)){
			$data=@unserialize($raw,array('allowed_classes'=>false));
			if($data===false && trim($raw)!=='b:0;') return $default;
			return care2x_serial_restore_int_keys($data);
		}

		return $default;
	}
}
?>
