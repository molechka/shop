<?php

namespace api\models;

class ParamModel {

    static function getFile($field_name) {
        if (isset($_FILES[$field_name])) {
            return $_FILES[$field_name];
        }
        return null;
    }

    static function get($field_name) {

        $post_vars = \yii::$app->request->post();
        $get_vars = \yii::$app->request->get();
        if (isset($post_vars[$field_name])) {
            return $post_vars[$field_name];
        }
        if (isset($get_vars[$field_name])) {
            return $get_vars[$field_name];
        }

        $data_input = file_get_contents('php://input');

        $json = json_decode($data_input, true);

        if (isset($json) and is_array($json)) {
            if (isset($json[$field_name])) {
                return $json[$field_name];
            }
        }
        try {
            $ob = simplexml_load_string($data_input);
            $json = json_encode($ob);
            $xml_data = json_decode($json, true);
            if (isset($xml_data) and is_array($xml_data) and count($xml_data) > 0) {
                \plugsystem\GlobalParams::set("isxml", true);
                if (isset($xml_data[$field_name])) {
                    return $xml_data[$field_name];
                }
            }
        } catch (\Exception $e) {
            
        }
        return null;
    }

}
