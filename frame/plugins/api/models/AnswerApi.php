<?php

namespace api\models;

class AnswerApi {

    static function err($method_err, $field_err, $error, $message) {

        return array('method' => $method_err, 'status' => 'error', 'field_error' => $field_err, "error" => $error, "message" => $message);
    }

    static function ok($method_name, $result) {
        return array('method' => $method_name, 'status' => 'ok', 'result' => $result);
    }

}
