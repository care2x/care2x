<?php
// PHP 8 compatibility polyfills for legacy code

if (!function_exists('each')) {
    function each(array &$array) {
        $key = key($array);
        if ($key === null) return false;
        $value = current($array);
        next($array);
        return [1 => $value, 'value' => $value, 0 => $key, 'key' => $key];
    }
}

// Stage 6: the create_function() polyfill (an eval wrapper) was
// removed. Grep found no live callers in the application - only
// commented-out lines in the xmlrpc wrappers and a Smarty comment -
// so nothing may resurrect eval through it. Use closures instead.

if (!function_exists('ereg')) {
    function ereg($pattern, $string, &$regs = null) {
        $delim = '/';
        $pat = $pattern;
        if ($pattern === '' || $pattern[0] !== $delim) {
            $pat = $delim . str_replace($delim, '\\' . $delim, $pattern) . $delim;
        }
        $res = @preg_match($pat, $string, $matches);
        if ($res && $regs !== null) $regs = $matches;
        return (int)$res;
    }
}

if (!function_exists('eregi')) {
    function eregi($pattern, $string, &$regs = null) {
        $delim = '/';
        $pat = $pattern;
        if ($pattern === '' || $pattern[0] !== $delim) {
            $pat = $delim . str_replace($delim, '\\' . $delim, $pattern) . $delim . 'i';
        }
        $res = @preg_match($pat, $string, $matches);
        if ($res && $regs !== null) $regs = $matches;
        return (int)$res;
    }
}

if (!function_exists('split')) {
    function split($pattern, $string, $limit = -1) {
        $delim = '/';
        $pat = $pattern;
        if ($pattern === '' || $pattern[0] !== $delim) {
            $pat = $delim . str_replace($delim, '\\' . $delim, $pattern) . $delim;
        }
        return preg_split($pat, $string, $limit);
    }
}
