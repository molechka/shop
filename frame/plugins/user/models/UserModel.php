<?php

namespace user\models;

class UserModel {

    static function save() {
        $user = UserModel::getMy();
        $post = \yii::$app->request->post();
        $update = array();
        if (isset($post['name']) and is_string($post['name']) and strlen($post['name']) > 0) {
            $update['name'] = strip_tags($post['name']);
        }

        if (isset($post['email']) and filter_var($post['email'], FILTER_VALIDATE_EMAIL)) {
            $new_user = \db\SqlQuery::get(array("email" => strtolower($post['email'])), "users");
            if (isset($new_user) and is_array($new_user)) {
                if ($new_user['last_id'] != $user['last_id']) {
                    \plugsystem\models\NotifyModel::add("Email уже занят!");
                    return false;
                }
            }
            $update = array('email' => strtolower($post['email']));
        }
        if (count($update)) {

            \db\SqlQuery::update("users", $update, array("last_id" => $user['last_id']));
            return true;
        }
        return false;
    }

    static function changePassword() {
        $user = UserModel::getMy();
        $post = \yii::$app->request->post();
        $oldpassword = false;
        if (isset($post['oldpassword']) and is_string($post['oldpassword']) and strlen($post['oldpassword']) > 0) {
            $hash = hash("sha512", $post['oldpassword']);
            if ($hash == $user['password']) {
                $oldpassword = true;
            }
        }
        if ($oldpassword == false) {
            \plugsystem\models\NotifyModel::add("Старый пароль неверный!");
            return false;
        }
        if (!(isset($post['newpassword']) and is_string($post['newpassword']) and strlen($post['newpassword']) > 0)) {
            \plugsystem\models\NotifyModel::add("Вы не ввели новый пароль!");

            return false;
        }
        if (!(isset($post['newpassword']) and isset($post['newpassword2']) and $post['newpassword'] == $post['newpassword2'])) {
            \plugsystem\models\NotifyModel::add("Пароль и повтор пароля неравны!");

            return false;
        }

        $update = array();
        $update['password'] = hash("sha512", $post['newpassword']);
        \db\SqlQuery::update("users", $update, array("last_id" => $user['last_id']));
        return true;
    }

    static function login() {
        $post = \yii::$app->request->post();
        if (isset($post['email']) and filter_var($post['email'], FILTER_VALIDATE_EMAIL)
                and isset($post['password']) and is_string($post['password']) and strlen($post['password']) > 0) {
            $condition = array('and',
                array("enable" => 1),
                array("email" => strtolower($post['email'])),
                array("password" => hash("sha512", $post['password'])));
            $user = \db\SqlQuery::get($condition, "users");
            if (isset($user) and is_array($user)) {
                $session = new \plugsystem\models\SessionModel();
                $session->set("user_auth", $user);

                return true;
            }
        }
        return false;
    }

    static function getMy() {
        UserModel::isLogin();

        $user = \plugsystem\GlobalParams::get("user_auth");
        return $user;
    }

    static function isLogin() {
        $tmp_user = \plugsystem\GlobalParams::get("user_auth");
        if (isset($tmp_user) and is_array($tmp_user)) {
            return true;
        }
        $session = new \plugsystem\models\SessionModel();
        $session_user = $session->get("user_auth");
        if (isset($session_user) and is_array($session_user)) {
            $user = \db\SqlQuery::get(array("and", array("enable" => 1), array("last_id" => $session_user['last_id'])), "users");
            if (isset($user) and is_array($user)) {
                \plugsystem\GlobalParams::set("user_auth", $user);
                return true;
            }
        }
        return false;
    }

    static function register() {
        $post = \yii::$app->request->post();
        if (!(isset($post['name']) and is_string($post['name']) and strlen($post['name']) > 0)) {
            \plugsystem\models\NotifyModel::add("Вы не указали Имя");
            return false;
        }
        if (!(isset($post['email']) and filter_var($post['email'], FILTER_VALIDATE_EMAIL))) {
            \plugsystem\models\NotifyModel::add("Вы не указали Email");
            return false;
        }
        $query = new \yii\db\Query();
        $query->from("users")->where(array("email" => strtolower($post['email'])));
        $count = $query->count();
        if ($count > 0) {
            \plugsystem\models\NotifyModel::add("Пользователь с таким email уже зарегистрирован!");
            return false;
        }
        if (!(isset($post['password']) and is_string($post['password']) and strlen($post['password']) > 0)) {
            \plugsystem\models\NotifyModel::add("Вы не указали Пароль");
            return false;
        }
        if (!(isset($post['password']) and isset($post['password2']) and $post['password'] == $post['password2'])) {
            \plugsystem\models\NotifyModel::add("Пароль и повтор пароля не равны!");
            return false;
        }

        $insert = array();
        $insert['name'] = strip_tags($post['name']);
        $insert['email'] = strtolower($post['email']);
        $insert['enable'] = 1;
        $insert['password'] = hash("sha512", $post['password']);

        \db\SqlQuery::insert($insert, "users");
        return true;
    }

}
