<?php

namespace soap\controllers\frontend;

use plugsystem\GlobalParams;
use WSDL\Annotation\BindingType;
use WSDL\Annotation\SoapBinding;
use WSDL\Builder\WSDLBuilder;
use WSDL\WSDL;

class WrapperSoapServer {

    /**
     * @WebMethod
     * @param int $id
     * @return string $result
     */
    public function getUserString($id) {
        return 'result';
        //return array('1', '2', '3', '4');
    }

}

class Soap extends \plugsystem\core\FrontendController {

    public function actionIndex() {
        $url = \yii\helpers\Url::base(true) . "/soap/index";
        $document_root = GlobalParams::getDocumentRoot();
        require_once $document_root . '/frame/soap_core/Service.php';
        require_once $document_root . '/frame/soap_core/MethodsProvider.php';
        ini_set("soap.wsdl_cache_enabled", 0);

        $builder = WSDLBuilder::instance()
                ->setName('RpcLiteralService')
                ->setTargetNamespace('http://foo.bar/rpcliteralservice')
                ->setNs('http://foo.bar/rpcliteralservice/types')
                ->setLocation($url)
                ->setStyle(SoapBinding::RPC)
                ->setUse(SoapBinding::LITERAL)
                ->setSoapVersion(BindingType::SOAP_11)
                ->setMethods(\MethodsProvider::get());

        $wsdl = WSDL::fromBuilder($builder);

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
    }

}
