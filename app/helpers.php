<?php

use App\Data\AppContent;

if (! function_exists('app_content')) {
    /**
     * Access SyauqiPro content via dot-notation key.
     *
     * Examples:
     *   app_content()                      // whole array
     *   app_content('app.name')            // "SyauqiPro"
     *   app_content('greeting.morning')    // array of greetings
     *   app_content('missing.key', 'def')  // "def"
     */
    function app_content(?string $key = null, $default = null)
    {
        static $content = null;

        if ($content === null) {
            $content = AppContent::all();
        }

        if ($key === null) {
            return $content;
        }

        $value = $content;

        foreach (explode('.', $key) as $segment) {
            if (is_array($value) && array_key_exists($segment, $value)) {
                $value = $value[$segment];
            } else {
                return $default;
            }
        }

        return $value;
    }
}

if (! function_exists('app_content_random')) {
    /**
     * Return a random element from the content at the given key when it is a
     * non-empty array, otherwise return the value (or null if not found).
     */
    function app_content_random(string $key)
    {
        $value = app_content($key);

        if (is_array($value) && $value !== []) {
            return $value[array_rand($value)];
        }

        return $value;
    }
}
