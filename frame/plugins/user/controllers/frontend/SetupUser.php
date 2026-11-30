<?php

namespace user\controllers\frontend;

use plugsystem\GlobalParams;

class SetupUser extends \plugsystem\core\FrontendController {

    function __construct() {
        parent::__construct();
        if (!\user\models\UserModel::isLogin()) {
            GlobalParams::$helper->redirect("/user/login/index");
        }
    }

    function actionIndex() {
        $data = array();
        $data['user'] = \user\models\UserModel::getMy();
        $data['addrs'] = \user\models\AddrModel::all();
        $data['phones'] = \user\models\PhoneModel::all();

        return $this->render("setup", $data);
    }

    function actionSave() {
        $result = \user\models\UserModel::save();
        if ($result) {
            \plugsystem\models\NotifyModel::add("Изменения сохранены!");
        }
        GlobalParams::$helper->returnback();
    }

    function actionChangepw() {

        $result = \user\models\UserModel::changePassword();
        if ($result) {
            \plugsystem\models\NotifyModel::add("Пароль успешно изменен!");
        }
        GlobalParams::$helper->returnback();
    }

    function actionDoaddr() {
        $result = \user\models\AddrModel::add();
        if ($result) {
            \plugsystem\models\NotifyModel::add("Адрес добавлен");
        }
        GlobalParams::$helper->returnback();
    }

    function actionDophone() {
        $result = \user\models\PhoneModel::add();
        if ($result) {
            \plugsystem\models\NotifyModel::add("Телефон добавлен");
        }
        GlobalParams::$helper->returnback();
    }

    function actionAddr_default($last_id) {
        $user = \user\models\UserModel::getMy();
        \db\SqlQuery::update('user_addrs', array('isdefault' => 0), array('user' => $user['last_id']));
        \db\SqlQuery::update('user_addrs', array('isdefault' => 1), array('last_id' => (int) $last_id, 'user' => $user['last_id']));
        GlobalParams::$helper->returnback();
    }

    function actionPhone_default($last_id) {
        $user = \user\models\UserModel::getMy();
        \db\SqlQuery::update('user_phones', array('isdefault' => 0), array('user' => $user['last_id']));
        \db\SqlQuery::update('user_phones', array('isdefault' => 1), array('last_id' => (int) $last_id, 'user' => $user['last_id']));
        GlobalParams::$helper->returnback();
    }

}
