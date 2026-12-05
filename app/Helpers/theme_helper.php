<?php

if (!function_exists('nightModeCookieName')) {
    function nightModeCookieName(): string
    {
        return 'nightMode';
    }
}

if (!function_exists('nightModeOn')) {
    function nightModeOn(): bool
    {
        $value = $_COOKIE[nightModeCookieName()] ?? '';
        return $value === 'dark';
    }
}

if (!function_exists('nightModeHtmlClass')) {
    function nightModeHtmlClass(): string
    {
        return nightModeOn() ? 'dark-theme' : 'light-theme';
    }
}
