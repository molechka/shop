<?php

namespace db;

use plugsystem\GlobalParams;
use Yii;
use \yii\web\Cookie;
use \yii\db\Query;

/*

  модуль для сохранения важных данных в куки

 */

class AuthHelper {

    public static function sync() {
        $params = GlobalParams::params();

        $type = $params['type'];
        if ($type != "cron") {
            $cookies = Yii::$app->request->cookies;
            $result = $cookies->getValue("cokie_" . $type);

            if (!is_null($result)) {
                AuthHelper::update($result);
            }
        }
    }

    static function delete() {

        SqlQuery::delete("__auth__helper", array('remote_ip' => $_SERVER['REMOTE_ADDR']));
    }

    public static function update($hash) {
        $params = GlobalParams::params();
        $type = $params['type'];

        $query = new Query();
        $query->select("*")->from("__auth__helper")->where(array("=", "remote_ip", $_SERVER['REMOTE_ADDR']));
        $query->andWhere(array('=', "type", $type))->andWhere(array("=", "key_access", $hash));


        $get = $query->one();

        if (is_array($get)) {
            $get['object'] = json_decode($get['object'], true);
            if (is_array($get['object'])) {
                $session = GlobalParams::$session;

                foreach ($get['object'] as $key => $val) {
                    $session->set($key, $val);
                }
            } else {
                \Yii::$app->db->createCommand()->delete("__auth__helper", ['id_auth' => (int) $get['id_auth']])->execute();
            }
        }

        // if (!is_null($get)) {
        //     var_dump($get);
        //     exit;
        // }
    }

    public static function doAdd($array) {
        $params = GlobalParams::params();
        $type = $params['type'];

        \Yii::$app->db->createCommand()->delete("__auth__helper", ['type' => $type, 'remote_ip' => $_SERVER['REMOTE_ADDR']])->execute();


        $array_insert = array();
        $array_insert['type'] = $type;
        $array_insert['remote_ip'] = $_SERVER['REMOTE_ADDR'];
        $array_insert['object'] = json_encode($array);
        $array_insert['key_access'] = Yii::$app->security->generateRandomString();

        SqlQuery::insert($array_insert, "__auth__helper");

        Yii::$app->response->cookies->add(new \yii\web\Cookie([
            'name' => 'cokie_' . $type,
            'value' => $array_insert['key_access'],
            'expire' => time() + 86400 * 365
        ]));
    }

}
