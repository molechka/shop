<?php

namespace builder\models;

use Lazer\Classes\Database as Lazer;
use yii\base\ExitException;
use yii\base\ErrorException;
use Exception;

class BuilderConf {

    static function listTypes() {
        $result = \plugsystem\GlobalParams::get("load_types_block");
        if (!is_array($result)) {
            $result = array();
        }
        $tables = \db\JsonQuery::all("builders");

        if (count($tables)) {
            foreach ($tables as $table) {

                $id = "builder_" . $table->id;
                $result[] = array('id' => $id, 'class' => '\\builder\models\\Block', 'op' => $table->id, 'value' => 'show', "title" => 'Страница ' . $table->name);
            }
        }


        \plugsystem\GlobalParams::set("load_types_block", $result);
    }

    static function all() {
        $rows = \db\JsonQuery:: all("builders");

        return $rows;
    }

    static function get($last_id, $isarray = true) {
        $row = \db\JsonQuery::get((int) $last_id, "builders");
        if (is_object($row)) {
            if ($isarray) {
                $result = array();
                $result['id'] = $row->id;
                $result['name'] = $row->name;
                $result['html'] = $row->html;
                $result['json'] = json_decode($row->json, true);
                if (!is_array($result['json'])) {
                    $result['json'] = array();
                }
                return $result;
            } else {
                return $row;
            }
        } else {
            return false;
        }
    }

    static function event() {
        $result = \plugsystem\GlobalParams::get("load_types");
        if (!is_array($result)) {
            $result = array();
        }
        $config = new \builder\config();
        $route = $config->getRoute();

        $tables = \db\JsonQuery::all("builders");

        if (count($tables)) {
            foreach ($tables as $table) {
                $result[] = array('value' => '/' . $config->getRoute() . '/' . $table->id, "title" => 'Страница ' . $table->name);
            }
        }


        \plugsystem\GlobalParams::set("load_types", $result);
    }

    static function add($localstorage) {
        $html = "";

        if (isset($_POST['pages']) and count($_POST['pages'])) {
            foreach ($_POST['pages'] as $name => $content) {
                $html = $content;

                break;
            }
        }
        $obj = json_decode($localstorage, true);
        $name = "index";
        if (isset($_POST['name'])) {
            $name = strip_tags($_POST['name']);
        }
        $table = \db\JsonQuery::insert("builders");
        $table->html = $html;
        $table->name = $name;
        $table->json = $localstorage;
        $table->save();
        \plugsystem\GlobalParams::$helper->redirect("builder/page/" . $table->id);
    }

    static function update($table, $localstorage) {
        $html = "";

        if (isset($_POST['pages']) and count($_POST['pages'])) {
            foreach ($_POST['pages'] as $name => $content) {

                $html = $content;

                break;
            }
        }
        $obj = json_decode($localstorage, true);

        if (isset($_POST['name'])) {
            $table->name = strip_tags($_POST['name']);
        }


        $table->html = $html;
        $table->json = $localstorage;
        $table->save();
    }

    static function init() {
        try {
            \Lazer\Classes\Helpers\Validate::table('builders')->exists();
        } catch (Exception $ex) {
            $result = Lazer::create('builders', array(
                        'id' => 'integer',
                        'name' => 'string',
                        'html' => 'string',
                        'json' => 'string'
            ));
            //Database doesn't exist
        }
    }

}
