<?php

namespace user\controllers\frontend;

use plugsystem\GlobalParams;

class RegisterUser extends \plugsystem\core\FrontendController {

    function __construct() {
        parent::__construct();
        if (\user\models\UserModel::isLogin()) {
            GlobalParams::$helper->redirect("/");
        }
    }

    public function actionIndex() {
        $data = array();
        return $this->render("register", $data);
    }

    public function actionDoit() {

        $result = \user\models\UserModel::register();
        if ($result) {
            \plugsystem\models\NotifyModel::add("Теперь вы можете войти используя свой email и пароль!");
            GlobalParams::$helper->redirect("/user/login/index");
        } else {
            GlobalParams::$helper->returnback();
        }
    }

}
