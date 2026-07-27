<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Handle language selection via GET parameter
if (isset($_GET['lang'])) {
    $allowed_langs = ['en', 'ckb'];
    if (in_array($_GET['lang'], $allowed_langs)) {
        $_SESSION['lang'] = $_GET['lang'];
    }
}

// Default language is English
$current_lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'en';

// Load language dictionary
$lang_dict = require __DIR__ . '/../config/lang.php';
$translations = isset($lang_dict[$current_lang]) ? $lang_dict[$current_lang] : $lang_dict['en'];

/**
 * Get translation for a key
 */
if (!function_exists('__')) {
    function __($key, $default = null) {
        global $translations, $lang_dict;
        if (isset($translations[$key])) {
            return $translations[$key];
        }
        if (isset($lang_dict['en'][$key])) {
            return $lang_dict['en'][$key];
        }
        return $default !== null ? $default : $key;
    }
}

/**
 * Get current language code
 */
if (!function_exists('get_lang')) {
    function get_lang() {
        global $current_lang;
        return $current_lang;
    }
}

/**
 * Get current text direction (ltr or rtl)
 */
if (!function_exists('get_dir')) {
    function get_dir() {
        global $translations;
        return isset($translations['dir']) ? $translations['dir'] : 'ltr';
    }
}
?>
