<?php

namespace languages\models;

use db\SqlDocument;
use plugsystem\models\NotifyModel;
use plugsystem\GlobalParams;

class LanguageParse {

    static function start_one($result) {



        $params = GlobalParams::params();
        if ($params['type'] == "frontend") {
            $langs = LanguageHelp::getAll();
            if (count($langs)) {
                $current = LanguageHelp::get();
                if (is_array($result) and count($result) > 0) {
                    foreach ($result as $key => $val) {
                        if (!is_array($val)) {
                            if (isset($result[$key . "_" . $current]) and strlen($result[$key . "_" . $current]) > 1) {

                                $result[$key] = LanguageParse::start_one($result[$key . "_" . $current]);
                            }
                        } else {

                            $result[$key] = LanguageParse::start_one($val);
                        }
                    }
                }
            }
        }

        return $result;
    }

    static function start_list($results) {
        $langs = LanguageHelp::getAll();
        if (count($langs)) {
            foreach ($results as $key => $row) {
                if (is_array($row)) {
                    $row = LanguageParse::start_one($row);
                }
                $results[$key] = $row;
            }
        }

        return $results;
    }

}
