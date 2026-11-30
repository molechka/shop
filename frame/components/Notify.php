<?php

namespace plugcomponents;

use plugsystem\GlobalParams;

class Notify {

    public static function add($message, $type = "success", $custom = array()) {
        $session = GlobalParams::$session;
        $array = $session->get("notifysv2");
        if (!(isset($array) and is_array($array))) {
            $array = array();
        }

        $array[] = array('message' => $message, "type" => $type, 'custom' => $custom);
        $session->set("notifysv2", $array);
    }

    public static function getAll() {
        $session = GlobalParams::$session;
        $array = $session->get("notifysv2");


        if (!is_array($array)) {
            $array = array();
        }
        $session->delete("notifysv2");
        return $array;
    }

}
