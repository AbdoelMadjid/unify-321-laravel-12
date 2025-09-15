<?php

if (! function_exists('active_class')) {
    function active_class($patterns, $output = 'active') {
        foreach ((array) $patterns as $pattern) {
            if (request()->is($pattern)) {
                return $output;
            }
        }
        return '';
    }
}
