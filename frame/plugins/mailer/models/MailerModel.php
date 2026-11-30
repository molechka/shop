<?php

namespace mailer\models;

use db\SqlDocument;
use plugsystem\models\NotifyModel;

class MailerModel {

    static function getAdminAccess() {

        $admin_access = \plugsystem\GlobalParams::get("admin_access");
        if (!is_array($admin_access)) {
            $admin_access = array();
        }
        $admin_access['mailer'] = array('name' => 'mailer', "title" => "Настройка почты ");



        \plugsystem\GlobalParams::set("admin_access", $admin_access);
    }

    public static function save() {
        $type_available = array('smtp', 'sendmail');
        $run_type_available = array('standart', 'cron');
        $encryption_available = array('ssl', 'tls', 'none');
        if (!(isset($_POST['encryption']) and is_string($_POST['encryption']) and in_array($_POST['encryption'], $encryption_available))) {
            NotifyModel::add("Вы не указали тип шифрования!");
            return false;
        }
        if (!(isset($_POST['type']) and is_string($_POST['type']) and in_array($_POST['type'], $type_available))) {
            NotifyModel::add("Вы не указали тип отправки!");
            return false;
        }

        if (!(isset($_POST['host']) and is_string($_POST['host']) and strlen($_POST['host']) > 0)) {
            NotifyModel::add("Вы не указали  Хост!");
            return false;
        }
        if (!(isset($_POST['port']) and is_numeric($_POST['port']) and (int) $_POST['port'] > 0)) {
            NotifyModel::add("Вы не указали порт!");
            return false;
        }
        if (!(isset($_POST['email']) and is_string($_POST['email']) and filter_var($_POST['email'], FILTER_VALIDATE_EMAIL))) {
            NotifyModel::add("Вы не указали email!");
            return false;
        }
        if (!(isset($_POST['password']) and is_string($_POST['password']) and strlen($_POST['password']) > 0)) {
            NotifyModel::add("Вы не указали  Хост!");
            return false;
        }
        $array = array();
        $array['type'] = $_POST['type'];
        $array['run_type'] = "standart";
        $array['host'] = strip_tags($_POST['host']);
        $array['port'] = (int) $_POST['port'];
        $array['email'] = strtolower($_POST['email']);
        $array['password'] = $_POST['password'];
        $array['encryption'] = $_POST['encryption'];

        SqlDocument::update($array, "phpmailer_config", 0);
        NotifyModel::add("Данные сохранены!");
        return true;
    }

}
