<?php

namespace admins\models;

use db\SqlDocument;
use mg\mongogrid\OneField;
use plugsystem\GlobalParams;
use plugsystem\models\NotifyModel;

class AdminModel {

    public static function doAdd() {
        $access = AdminModel::getAccess();
        $option = GlobalParams::params();

        if (isset($_POST['access']) and is_array($_POST['access']) and count($_POST['access']) > 0) {
            foreach ($_POST['access'] as $h => $ac) {
                if (!isset($access[$ac])) {
                    unset($_POST['access'][$h]);
                }
            }
            $_POST['access'] = array_values($_POST['access']);
        }
        $name = null;
        if (isset($_POST['login']) and is_string($_POST['login'])) {
            $allowed = array(".", "-", "_");
            if (strlen($_POST['login']) >= 3 and strlen($_POST['login']) < 16 and ctype_alnum(str_replace($allowed, '', $_POST['login']))) {
                $name = $_POST['login'];
            }
        }
        if (is_null($name)) {
            NotifyModel::add("Вы не указали логин!");
            return false;
        }
        if (!(isset($_POST['password']) and is_string($_POST['password']) and strlen($_POST['password']))) {
            NotifyModel::add("Вы не указали пароль");
            return false;
        }
        if (!(isset($_POST['access']) and is_array($_POST['access']) and count($_POST['access']) > 0)) {
            NotifyModel::add("Вы не указали права администратора!");
            return false;
        }
        $res = SqlDocument::all("admins", "login", $name);
        if (count($res) > 0) {
            NotifyModel::add("Поле с указанным логином уже существует");
            return false;
        }
        $insert = array();
        $insert['login'] = strtolower($name);

        $insert['salt'] = AdminModel::rand_passwd();
        $insert['password'] = hash("sha512", $_POST['password'] . "" . $insert['salt']);
        $insert['access'] = $_POST['access'];
        SqlDocument::insert($insert, "admins");
        NotifyModel::add('Админ  добавлен в систему');
        return false;
    }

    public static function rand_passwd($length = 8, $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789') {
        return substr(str_shuffle($chars), 0, $length);
    }

    public static function getAll() {
        $rows = SqlDocument::all("admins");
        $access = AdminModel::getAccess();
        if (count($rows)) {
            foreach ($rows as $key => $row) {
                if (count($access)) {
                    foreach ($row['access'] as $kk => $ac) {
                        if ($access[$ac]) {
                            $row['access'][$kk] = $access[$ac]['title'];
                        }
                    }
                }


                $rows[$key] = $row;
            }
        }
        return $rows;
    }

    public static function getAccess() {
        $result = array();
        $result['all'] = array('name' => 'all', "title" => "Доступ ко всему");
        $result['admin'] = array('name' => 'admin', "title" => "Доступ к управлению администраторами");
        $result['api'] = array('name' => 'api', 'title' => 'Доступ к API');
        \plugsystem\models\EventModel::run("admin_access", array());
        $all = GlobalParams::get("admin_access");

        if (isset($all) and is_array($all) and count($all)) {
            foreach ($all as $ac) {
                $result[$ac['name']] = $ac;
            }
        }

        return $result;
    }

    public static function updatePassword($admin) {
        $admin_key = $admin['id_key'];
        if (isset($admin['id_key'])) {
            unset($admin['id_key']);
        }

        if ((isset($_POST['edit_password']) and is_string($_POST['edit_password']) and strlen($_POST['edit_password']) > 2) and isset($_POST['edit_password_2']) and $_POST['edit_password'] == $_POST['edit_password_2']) {
            $admin['salt'] = AdminModel::rand_passwd();
            $admin['password'] = hash("sha512", $_POST['edit_password'] . "" . $admin['salt']);
            $session = GlobalParams::$session;
            $session->set("admin_password", $_POST['edit_password']);
            \db\AuthHelper::delete();
            SqlDocument::update($admin, "admins", $admin_key);
            $array_to_cookies = array('admin_is_root' => false, 'admin_is_login' => true, 'admin_login' => $admin['login'], 'admin_password' => $_POST['edit_password']);
            \db\AuthHelper::doAdd($array_to_cookies);


            NotifyModel::add('Пароль изменен!');
            return true;
        } else {
            \plugcomponents\Notify::add("Пароли не совпадают!");
            return false;
        }
    }

    public static function update($admin, $admin_key) {
        $access = AdminModel::getAccess();
        $option = GlobalParams::params();

        if (isset($_POST['access']) and is_array($_POST['access']) and count($_POST['access']) > 0) {
            foreach ($_POST['access'] as $h => $ac) {
                if (!isset($access[$ac])) {
                    unset($_POST['access'][$h]);
                }
            }
            $_POST['access'] = array_values($_POST['access']);
        }
        $name = null;
        if (isset($_POST['login']) and is_string($_POST['login'])) {
            $allowed = array(".", "-", "_");
            if (strlen($_POST['login']) >= 3 and strlen($_POST['login']) < 16 and ctype_alnum(str_replace($allowed, '', $_POST['login']))) {
                $name = $_POST['login'];
            }
        }

        if ((isset($_POST['password']) and is_string($_POST['password']) and strlen($_POST['password']) > 2)) {
            $admin['salt'] = AdminModel::rand_passwd();
            $admin['password'] = hash("sha512", $_POST['password'] . "" . $admin['salt']);
        }
        if ((isset($_POST['access']) and is_array($_POST['access']) and count($_POST['access']) > 0)) {
            $admin['access'] = $_POST['access'];
        }
        if (!is_null($name)) {
            $res = SqlDocument::all("admins", "login", $name);
            if (count($res) == 0) {
                $admin['login'] = $name;
            }
        }


        SqlDocument::update($admin, "admins", $admin_key);


        NotifyModel::add('Данные обновлены!');

        return false;
    }

}
