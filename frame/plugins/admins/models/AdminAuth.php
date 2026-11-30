<?php

namespace admins\models;

use db\AuthHelper;
use db\SqlDocument;
use plugsystem\GlobalParams;
use plugsystem\foradmin\Helper;
use plugsystem\models\NotifyModel;
use Yii;

class AdminAuth {

    public static function logout() {
        $session = GlobalParams::$session;
        $session->delete("admin_is_login");
        $session->delete("admin_login");
        $session->delete("admin_password");
        $cookies = Yii::$app->response->cookies;
        $cookies->remove('cokie_backend');
    }

    static function getMy() {
        $session = GlobalParams::$session;
        $admin_login = $session->get("admin_login");
        $admins_data = SqlDocument::one("admins", "login", $admin_login, true);
        return $admins_data;
    }

    public static function isLogin() {
        $session = GlobalParams::$session;
        $option = GlobalParams::get("main_setting");
        $status = $session->get("admin_is_login");
        $admin_login = $session->get("admin_login");
        $admin_password = $session->get("admin_password");

        if (isset($option['admin_password']) and isset($option['admin_login'])
                and isset($admin_login) and isset($admin_password) and $option['admin_password'] == $admin_password and $option['admin_login'] == $admin_login) {
            return true;
        } else {
            if (isset($admin_login) and isset($admin_password)) {

                $admins_data = \db\SqlDocument::one("admins", "login", $admin_login);


                if (isset($admins_data) and is_array($admins_data) and isset($admins_data['password'])) {

                    $hash_password = hash("sha512", $admin_password . $admins_data['salt']);

                    if ($admins_data['login'] == $admin_login and $admins_data['password'] == $hash_password) {
                        return true;
                    }
                }
            }
        }
        AdminAuth::logout();
        return false;
    }

    public static function have($name_access) {
        $session = GlobalParams::$session;
        $option = GlobalParams::get("main_setting");
        $status = $session->get("admin_is_login");
        $admin_login = $session->get("admin_login");
        $admin_password = $session->get("admin_password");

        if (isset($option['admin_password']) and isset($option['admin_login'])
                and isset($admin_login) and isset($admin_password) and $option['admin_password'] == $admin_password and $option['admin_login'] == $admin_login) {
            return true;
        } else {
            if (isset($admin_login) and isset($admin_password)) {
                $admins_data = SqlDocument::one("admins", "login", $admin_login);
                if (isset($admins_data) and is_array($admins_data)) {
                    $hash_password = hash("sha512", $admin_password . $admins_data['salt']);

                    if ($admins_data['login'] == $admin_login and $admins_data['password'] == $hash_password) {
                        if (in_array($name_access, $admins_data['access'])) {
                            return true;
                        } elseif (in_array("all", $admins_data['access'])) {
                            return true;
                        }
                    }
                }
            }
        }
        return false;
    }

    static function isRoot() {
        $session = GlobalParams::$session;

        $is_root = $session->get("admin_is_root");
        if (is_bool($is_root)) {
            return $is_root;
        } else {
            return false;
        }
    }

    public static function check() {
        $option = GlobalParams::get("main_setting");
        $result = false;
        if (isset($_POST['login']) and isset($_POST['password'])) {
            if (isset($option['admin_password']) and isset($option['admin_login']) and isset($_POST['login']) and $_POST['login'] == $option['admin_login'] and isset($_POST['password']) and $_POST['password'] == $option['admin_password']) {
                $session = GlobalParams::$session;
                $session->set("admin_is_login", true);
                $session->set("admin_login", $_POST['login']);
                $session->set("admin_password", $_POST['password']);
                $session->set("admin_is_root", true);
                $array_to_cookies = array('admin_is_root' => true, 'admin_is_login' => true, 'admin_login' => $_POST['login'], 'admin_password' => $_POST['password']);
                AuthHelper::doAdd($array_to_cookies);
                $result = true;
            } else {
                $admins_data = SqlDocument::one("admins", "login", $_POST['login']);

                if (isset($admins_data) and is_array($admins_data) and isset($admins_data['login'])) {



                    if ($admins_data['login'] == $_POST['login']) {
                        $hash_password = hash("sha512", $_POST['password'] . "" . $admins_data['salt']);

                        if ($admins_data['password'] == $hash_password) {


                            $session = GlobalParams::$session;
                            $session->set("admin_is_login", true);
                            $session->set("admin_login", $_POST['login']);
                            $session->set("admin_password", $_POST['password']);
                            //     $session->set("admin_is_root", false);
                            $array_to_cookies = array('admin_is_root' => false, 'admin_is_login' => true, 'admin_login' => $_POST['login'], 'admin_password' => $_POST['password']);
                            AuthHelper::doAdd($array_to_cookies);
                            $result = true;
                        }
                    }
                }
            }
        }

        $helper = new Helper();

        if (!$result) {
            NotifyModel::add("Вы ввели неправильный логин или пароль!");
            $helper->redirect("/index");
        } else {
            $helper->redirect("/index");
        }
    }

}
