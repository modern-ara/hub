<?php

namespace App\Helpers;

class Tools
{
    public static function convertPersianNumbersToEnglish($string = 1)
    {
        $persianNumbers = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹', 'أ', 'إ', 'ك', 'ي', 'ؤ', 'ة', 'ۀ', '', ''];
        $englishNumbers = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', 'ا', 'ا', 'ک', 'ی', 'و', '', '', '', ''];

        return str_replace($persianNumbers, $englishNumbers, $string);
    }

    public static function isMobile()
    {
        try {
            return $GLOBALS['isMobile'];
        } catch (\Exception $exception) {
            $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';

            return preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $ua);
        }
    }

    /**
     * Sanitize redirect URL to prevent open redirect vulnerability
     * Only allows relative paths (no external domains)
     *
     * @param  string|null  $url  The URL to sanitize
     * @return string|null Sanitized path or null if invalid
     */
    public static function sanitizeRedirectUrl($url)
    {
        if (empty($url)) {
            return null;
        }

        // If it's already a relative path (starts with /), validate it
        if (strpos($url, '/') === 0) {
            // Remove leading slash for processing
            $path = ltrim($url, '/');
            // Validate path contains only allowed characters (including query string)
            if (preg_match('/^[a-zA-Z0-9\/\?\&\=\-\.\_\~\%]+$/', $path)) {
                return $path;
            }

            return null;
        }

        // If it's a full URL, extract only the path
        $parsed = parse_url($url);

        // If parse_url fails or has no path, return null
        if ($parsed === false || ! isset($parsed['path'])) {
            return null;
        }

        // Check if it's an external domain (not our domain)
        if (isset($parsed['host'])) {
            $currentHost = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? '';
            // If host is different, reject it for security
            if (strtolower($parsed['host']) !== strtolower($currentHost)) {
                return null;
            }
        }

        // Extract path and query string
        $path = ltrim($parsed['path'], '/');

        // Add query string if exists
        if (isset($parsed['query'])) {
            $path .= '?'.$parsed['query'];
        }

        // Validate path contains only allowed characters
        if (preg_match('/^[a-zA-Z0-9\/\?\&\=\-\.\_\~\%]+$/', $path)) {
            return $path;
        }

        return null;
    }
}
