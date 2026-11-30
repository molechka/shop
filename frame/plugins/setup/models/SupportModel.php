<?php

namespace setup\models;

class SupportModel {

    static function send() {
        if (!(isset($_POST['title']) and is_string($_POST['title']) and strlen($_POST['title']) > 0)) {
            \plugsystem\models\NotifyModel::add("Вы не заполнили поле!");
            return false;
        }
        if (!(isset($_POST['message']) and is_string($_POST['message']) and strlen($_POST['message']) > 0)) {
            \plugsystem\models\NotifyModel::add("Вы не заполнили поле!");
            return false;
        }
        $path_conf = \plugsystem\GlobalParams::getDocumentRoot() . "/frame/mainconf";
        $content = file_get_contents($path_conf);
        $json = json_decode($content, true);

        if (is_array($json) and isset($json['key']) and isset($json['obj'])) {
            $content = $json['key'];
            $params['content'] = $content;
            $params['domain'] = $_SERVER['HTTP_HOST'];
            $params['title'] = strip_tags($_POST['title']);
            $params['message'] = strip_tags($_POST['message']);
            $request = SampleModel::sendRequest("/check/request", $params);

            if (SampleModel::checkHash($json['key'], $request)) {
                return true;
            } else {
                \plugsystem\models\NotifyModel::add("Ваш лицензионный ключ не действительный");

                return false;
            }
        } else {
            \plugsystem\models\NotifyModel::add("Невозможно отправить  сообщение,лицензионный ключ не найден!");
            return false;
        }
    }

}
