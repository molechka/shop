<?php

/*
  E11h70I37Qa44x49

 */
$_SERVER['DOCUMENT_ROOT'] = __DIR__;

if (php_sapi_name() == 'cli-server') {
    // Replicate the effects of basic "index.php"-hiding mod_rewrite rules
    // Tested working under FatFreeFramework 2.0.6 through 2.0.12.
    $_SERVER['SCRIPT_NAME'] = str_replace(__DIR__, '', __FILE__);
    $_SERVER['SCRIPT_FILENAME'] = __FILE__;
    $_SERVER['QUERY_STRING'] = $_SERVER["REQUEST_URI"];


    $_SERVER['DOCUMENT_ROOT'] = __DIR__;
    // Replicate the FatFree/WordPress/etc. .htaccess "serve existing files" bit
    $url_parts = parse_url($_SERVER["REQUEST_URI"]);
    $_req = rtrim($_SERVER['DOCUMENT_ROOT'] . $url_parts['path'], '/' . DIRECTORY_SEPARATOR);
    if (__FILE__ !== $_req && __DIR__ !== $_req && file_exists($_req)) {
        return false;    // serve the requested resource as-is.
    }
}


// comment out the following two lines when deployed to production
defined('YII_DEBUG') or define('YII_DEBUG', false);
defined('YII_ENV') or define('YII_ENV', 'dev1');
define('LAZER_DATA_PATH', realpath(dirname(__FILE__)) . '/frame/json/');

require(__DIR__ . '/frame/vendor/autoload.php');
require(__DIR__ . '/frame/vendor/yiisoft/yii2/Yii.php');

$config = require(__DIR__ . '/frame/config/web.php');

(new yii\web\Application($config))->run();
