<?php

namespace languages\models;

use db\SqlDocument;
use plugsystem\models\NotifyModel;
use plugsystem\GlobalParams;

class LanguageHelp {

    public static $default = "ru";

    static function session() {
        $session = new \plugsystem\models\SessionModel();
        return $session;
    }

    static function getDefault() {
        $default = null;
        $all = LanguagesModel::all();
        if (count($all)) {
            foreach ($all as $l) {
                if (isset($l['isdefault']) and $l['isdefault'] == 1) {
                    $default = $l['code'];
                    return $default;
                }
            }

            return $l['code'];
        }
    }

    public static function word($key, $array = array()) {
        $word = SqlDocument::get("words_languages", $key);
        $cur_lang = LanguageHelp::get();
        $default = LanguageHelp::getDefault();
        $result = null;
        if (is_array($word)) {
            if (isset($word['language_' . $cur_lang])) {
                $result = $word['language_' . $cur_lang];
            } elseif (isset($word['language_' . $default])) {
                $result = $word['language_' . $default];
            } else {
                $result = $key;
            }
        } else {
            $result = $key;
        }
        if (count($array)) {
            foreach ($array as $key => $val) {
                $result = str_replace("%" . $key . "%", $val, $result);
            }
        }

        return $result;
    }

    public static function val($val) {
        if (preg_match("/^([[:alnum:]])*$/", $val)) {

            LanguageHelp::session()->set("current_language", strip_tags($val));
        }
    }

    public static function set($lang = null) {
        if (isset($lang) and ! is_null($lang)) {
            if (preg_match("/^([[:alnum:]])*$/", $lang)) {
                $languages = LanguageHelp::getAll();
                if (in_array($lang, $languages)) {
                    $session = new \plugsystem\models\SessionModel();
                    $session->set("current_language", strip_tags($lang));
                }
            }
        }
//        else {
//            if (isset($_SERVER['HTTP_ACCEPT_LANGUAGE'])) {
//                $lang = substr($_SERVER['HTTP_ACCEPT_LANGUAGE'], 0, 2);
//                if (preg_match("/^([[:alnum:]])*$/", $lang)) {
//                    $current_lang = GlobalParams::$session->get('current_language');
//
//                    if (isset($current_lang) and $current_lang == false) {
//                        GlobalParams::$session->set("current_language", strip_tags($lang));
//                    }
//                }
//            }
//        }
    }

    static function parse() {
        $params = GlobalParams::params();

        if ($params['type'] == "frontend") {
            $render = GlobalParams::get("result_render");


            $lang = LanguageHelp::get();
            $result = SqlDocument::all("words_languages");

            if (count($result)) {
                foreach ($result as $key => $row) {

                    if (isset($row['language_' . $lang])) {


                        $render = str_replace("{" . $key . "}", $row['language_' . $lang], $render);
                    }
                }
            }

            GlobalParams::set("result_render", $render);
        }
    }

    public static function get() {
        $params = GlobalParams::params();
        if (isset($params['type'])) {
            $type = $params['type'];
            if ($type == "cron") {
                return LanguageHelp::getDefault();
            }
        }
        $default_language = LanguageHelp::getDefault();

        $current_lang = LanguageHelp::session()->get('current_language');
        $languages = LanguageHelp::getAll();
        if (!(isset($current_lang) and in_array($current_lang, $languages))) {
            $current_lang = $default_language;
        }

        return $current_lang;
    }

    public static function getAll() {
        $rows = SqlDocument::all("code_languages");
        $result = array();
        if (count($rows)) {
            foreach ($rows as $lang) {
                $result[] = $lang['code'];
            }
        }
        return $result;
    }

    public static function is() {
        $languages = LanguageHelp::getAll();
        if (count($languages)) {
            return true;
        } else {
            return false;
        }
    }

}
