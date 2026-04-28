<?php
/*
 * ---------------------------------------------------------------
 * APPLICATION ENVIRONMENT
 * ---------------------------------------------------------------
 * Change to 'production' on live server
 */
define('ENVIRONMENT', isset($_SERVER['CI_ENV']) ? $_SERVER['CI_ENV'] : 'development');

if (defined('ENVIRONMENT')) {
    switch (ENVIRONMENT) {
        case 'development':
            error_reporting(-1);
            ini_set('display_errors', 1);
            break;
        case 'production':
            ini_set('display_errors', 0);
            error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED & ~E_STRICT & ~E_USER_NOTICE & ~E_USER_DEPRECATED);
            break;
    }
}

$system_path    = 'system';
$application_folder = 'application';
$view_folder    = '';

/* ---------------------------------------------------------------
 * DO NOT EDIT BELOW THIS LINE
 * --------------------------------------------------------------- */

// Is the system path correct?
if (realpath($system_path) !== FALSE) {
    $system_path = realpath($system_path).DIRECTORY_SEPARATOR;
}

// Is the application path correct?
if (is_dir($application_folder)) {
    if (realpath($application_folder) !== FALSE) {
        $application_folder = realpath($application_folder).DIRECTORY_SEPARATOR;
    }
}

define('SELF',        pathinfo(__FILE__, PATHINFO_BASENAME));
define('FCPATH',      __DIR__.DIRECTORY_SEPARATOR);
define('SYSPATH',     $system_path);
define('APPPATH',     $application_folder.DIRECTORY_SEPARATOR);
define('VIEWPATH',    $view_folder !== '' ? rtrim($view_folder, '/\\').DIRECTORY_SEPARATOR : APPPATH.'views'.DIRECTORY_SEPARATOR);

require_once SYSPATH.'core/CodeIgniter.php';
