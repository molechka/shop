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
        \mg\MongoQuery::delete("__auth__helper", array('remote_ip' => $_SERVER['REMOTE_ADDR']));
    }

    public static function update($hash) {
        $params = GlobalParams::params();
        $type = $params['type'];


        $condition = array();
        $condition['remote_ip'] = $_SERVER['REMOTE_ADDR'];
        $condition['type'] = $type;
        $condition['key_access'] = $hash;
        $get = \mg\MongoQuery::get("__auth__helper", $condition);



        if (is_array($get)) {

            if (is_array($get['object'])) {
                $session = GlobalParams::$session;

                foreach ($get['object'] as $key => $val) {
                    $session->set($key, $val);
                }
            } else {
                \mg\MongoQuery::delete("__auth__helper", array('last_id' => $get['last_id']));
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
        $condition = array();
        $condition['type'] = $type;
        $condition['remote_ip'] = $_SERVER['REMOTE_ADDR'];
        \mg\MongoQuery::delete("__auth__helper", $condition);


        $array_insert = array();
        $array_insert['type'] = $type;
        $array_insert['remote_ip'] = $_SERVER['REMOTE_ADDR'];
        $array_insert['object'] = $array;
        $array_insert['key_access'] = Yii::$app->security->generateRandomString();

        \mg\MongoQuery::insert($array_insert, "__auth__helper");

        Yii::$app->response->cookies->add(new \yii\web\Cookie([
            'name' => 'cokie_' . $type,
            'value' => $array_insert['key_access'],
            'expire' => time() + 86400 * 365
        ]));
    }

}
