<?php

defined('YII_DEBUG') or define('YII_DEBUG', false);
defined('YII_ENV') or define('YII_ENV', 'dev1');
define('LAZER_DATA_PATH', realpath(dirname(__FILE__)) . '/frame/json/');

require(__DIR__ . '/frame/vendor/autoload.php');
require(__DIR__ . '/frame/vendor/yiisoft/yii2/Yii.php');

$config = require(__DIR__ . '/frame/config/web.php');

(new yii\web\Application($config));


$url = \yii\helpers\Url::base(true) . "/soap.php";
$document_root = \plugsystem\GlobalParams::getDocumentRoot();
require_once $document_root . '/frame/soap_core/Service.php';
require_once $document_root . '/frame/soap_core/MethodsProvider.php';
ini_set("soap.wsdl_cache_enabled", 0);

$builder = \WSDL\Builder\WSDLBuilder::instance()
        ->setName('RpcLiteralService')
        ->setTargetNamespace('http://foo.bar/rpcliteralservice')
        ->setNs('http://foo.bar/rpcliteralservice/types')
        ->setLocation($url)
        ->setStyle(\WSDL\Annotation\SoapBinding::RPC)
        ->setUse(\WSDL\Annotation\SoapBinding::LITERAL)
        ->setSoapVersion(\WSDL\Annotation\BindingType::SOAP_11)
        ->setMethods(\MethodsProvider::get());

$wsdl = \WSDL\WSDL::fromBuilder($builder);

if (isset($_GET['wsdl'])) {
    header("Content-Type: text/xml");
    echo $wsdl->create();
    exit;
}

$server = new \SoapServer($url . '?wsdl', [
    'uri' => $builder->getTargetNamespace(),
    'location' => $builder->getLocation(),
    'style' => SOAP_RPC,
    'use' => SOAP_LITERAL
        ]);
$server->setClass('Service');
$server->handle();

