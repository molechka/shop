<?php

namespace user\controllers\frontend;

use plugsystem\GlobalParams;

class LoginUser extends \plugsystem\core\FrontendController {

    function __construct() {
        parent::__construct();
        if (\user\models\UserModel::isLogin()) {
            GlobalParams::$helper->redirect("/");
        }
    }

    public function actionIndex() {
        $data = array();
        return $this->render("login", $data);
    }

    public function actionDoit() {

        $result = \user\models\UserModel::login();
        if ($result) {

            GlobalParams::$helper->redirect("/");
        } else {
            \plugsystem\models\NotifyModel::add("Email \ пароль неверный!");
            GlobalParams::$helper->returnback();
        }
    }

}
