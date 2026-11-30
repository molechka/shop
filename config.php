<?php

$options = array();


$option_install = array('plugins_directory' => $_SERVER['DOCUMENT_ROOT'] . "/frame/plugins/",
    'plugins_namespace' => '',
    'theme_path' => $_SERVER['DOCUMENT_ROOT'] . "/themeadmin/name/install",
    "query_string" => $_SERVER['REQUEST_URI'],
    'access' => '/install/',
    'checkinstall' => true,
    'manager' => '\\managers\\InstallManager',
    'files_convert' => array(
        " " => '_',
        'й' => 'io',
        'ц' => 'ch',
        'у' => 'y',
        'е' => 'e',
        'н' => 'h',
        'г' => 'g',
        'ш' => 'sh',
        'щ' => 'sh',
        'з' => 'z',
        'х' => 'x',
        'ъ' => '',
        'ф' => 'f',
        'ы' => 'u',
        'в' => 'v',
        'а' => 'a',
        'п' => 'p',
        'р' => 'r',
        'о' => 'o',
        'л' => 'l',
        'д' => 'd',
        'ж' => 'zh',
        'э' => 'a',
        'я' => 'ia',
        'ч' => 'ch',
        'с' => 's',
        'м' => 'm',
        'и' => 'i',
        'т' => 't',
        'ь' => '',
        'б' => 'b',
        'ю' => 'ui'
    )
);
$options['install'] = $option_install;


$option_frontend = array(
    'plugins_directory' => $_SERVER['DOCUMENT_ROOT'] . "/frame/plugins/",
    'theme_path' => $_SERVER['DOCUMENT_ROOT'] . "/themefrontend/",
    "query_string" => $_SERVER['REQUEST_URI'],
    'plugins_namespace' => '',
    'access' => '', 'manager' => '\\managers\\FrontendManager',
    'default_paginator_file' => __DIR__ . '/themefrontend/paginator.php',
    'post_validate' => array(
        '[block', "[menu", "{action}"
    )
);
$options['frontend'] = $option_frontend;
$option_backend = array('plugins_directory' => $_SERVER['DOCUMENT_ROOT'] . "/frame/plugins/",
    'plugins_namespace' => '',
    'theme_path' => $_SERVER['DOCUMENT_ROOT'] . "/themeadmin/name/",
    "query_string" => $_SERVER['REQUEST_URI'],
    "issupport" => true,
    'update_not_changes' => array(
    //    $_SERVER['DOCUMENT_ROOT'] . "/frame/commands/",
    //   $_SERVER['DOCUMENT_ROOT'] . "/frame/controllers/",
    //   $_SERVER['DOCUMENT_ROOT'] . "/frame/plugins/user",
    //   $_SERVER['DOCUMENT_ROOT'] . "/frame/plugins/lk",
    //   "{frontend.theme_path}"
    ),
    'access' => '/adminshop/',
    'admin_login' => 'admin',
    'admin_password' => 'change-me',
    'manager' => '\\managers\\BackendManager',
    'files_convert' => array(
        " " => '_',
        'й' => 'io',
        'ц' => 'ch',
        'у' => 'y',
        'е' => 'e',
        'н' => 'h',
        'г' => 'g',
        'ш' => 'sh',
        'щ' => 'sh',
        'з' => 'z',
        'х' => 'x',
        'ъ' => '',
        'ф' => 'f',
        'ы' => 'u',
        'в' => 'v',
        'а' => 'a',
        'п' => 'p',
        'р' => 'r',
        'о' => 'o',
        'л' => 'l',
        'д' => 'd',
        'ж' => 'zh',
        'э' => 'a',
        'я' => 'ia',
        'ч' => 'ch',
        'с' => 's',
        'м' => 'm',
        'и' => 'i',
        'т' => 't',
        'ь' => '',
        'б' => 'b',
        'ю' => 'ui'
    )
);

//$option_backend['update_not_changes']=  array(
//        $_SERVER['DOCUMENT_ROOT'] . "/frame/plugins/shop",
//        $_SERVER['DOCUMENT_ROOT'] . "/frame/plugins/user",
//        $_SERVER['DOCUMENT_ROOT'] . "/frame/plugins/vendor",
//        $_SERVER['DOCUMENT_ROOT'] . "/frame/plugins/mg",
//        $_SERVER['DOCUMENT_ROOT'] . "/frame/plugins/setup/",
//        $_SERVER['DOCUMENT_ROOT'] . "/frame/",
//        "{frontend.theme_path}",
//        "{backend.theme_path}",
//        "{backend.theme_path}",
//    );
$options['backend'] = $option_backend;

