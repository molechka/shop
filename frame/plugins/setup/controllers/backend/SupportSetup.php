<?php

namespace setup\controllers\backend;

use plugsystem\GlobalParams;
use plugsystem\models\NotifyModel;

class SupportSetup extends \plugsystem\core\FrontendController {

    function __construct() {
        parent::__construct();
        GlobalParams::set("nav", "support");
        if (!\setup\models\SetupModel::isSupport()) {
            GlobalParams::$helper->returnback();
            exit;
        }
    }

    public function actionIndex() {
        $data = array();
        return $this->render("support", $data);
    }

    public function actionSend() {
        $result = \setup\models\SupportModel::send();
        if ($result) {
            NotifyModel::add("Проверьте ваш email для подтверждения отправки запроса!");
        }
        GlobalParams::$helper->returnback();
    }

}
