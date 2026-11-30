Для создания чистого билда установщика необходимо 1.
Определить папку где будет находится установщик.
По умолчанию он находится в /themeadmin/name/install
В папке установщика по умолчанию лежат файлы отображения и конфигурации
в папке demo конфигурация под сайт с заполненными данными , developer соответственно конфигурация под программиста.
Если для вашей конфигурации необходимо чтобы вся база была предварительно очищена,то в папке конфигурации например в demo 
,должен лежать файл install.sql  и тогда перед исполнением кода в файле вся база будет предварительно полностью очищена!

Для автоматической инициализации установщика в корне необходимо создать файл notinstall
Файл /frame/config/web.php  должен быть следующего содержания
<?php
 
$params = require(__DIR__ . '/params.php');

$config = [
    'id' => 'basic',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'components' => [
        'request' => [
            // !!! insert a secret key in the following (if it is empty) - this is required by cookie validation
            'cookieValidationKey' => 'change-me',
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'user' => [
            'identityClass' => 'app\models\User',
            'enableAutoLogin' => true,
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'mailer' => [
            'class' => 'yii\swiftmailer\Mailer',
            // send all mails to a file by default. You have to set
            // 'useFileTransport' to false and configure a transport
            // for the mailer to send real emails.
            'useFileTransport' => false,
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
                [
                    'class' => 'yii\log\EmailTarget',
                    'levels' => ['info'],
                    'categories' => ['tomail'],
                    'message' => [
                        'from' => 'artemsuper@' . $_SERVER['HTTP_HOST'],
                        'to' => ['artem@noibiz.com'],
                        'subject' => $_SERVER['HTTP_HOST'] . ' logging',
                    ],
                ],
            ],
        ],
    
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                '/' => 'site/index',
                '<data:.*>' => 'site/index'
            ],
        ],
    ],
    'params' => $params,
];

if (YII_ENV_DEV) {
    // configuration adjustments for 'dev' environment
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => 'yii\debug\Module',
        'allowedIPs' => ['127.0.0.1', '::1', 'change-me'],
    ];

    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
        'allowedIPs' => ['127.0.0.1', '::1', 'change-me'],
    ];
}

return $config;


Папка /themefrontend должна быть полностью очищена.

Примеры архивов которые можно устанавливать как шаблоны
/files/tmpfiles/demo.zip
/files/tmpfiles/developer.zip


Архивы приедут позже

Проблемы при работе с Nginx в качестве веб-сервера 
https://gist.github.com/jamesvl/910325