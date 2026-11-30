<?php

namespace content\models;

use Yii;
use yii\db\Query;
use plugcomponents\Notify;
use db\SqlQuery;
use plugsystem\GlobalParams;

class RowModel {

    static function run_multioperations($name_table) {
        $condition = array('or');
        if (isset($_POST['ids']) and is_array($_POST['ids']) > 0) {
            foreach ($_POST['ids'] as $id) {
                if (is_numeric($id)) {
                    $condition[] = array("last_id" => (int) $id);
                }
            }
        }
        if (count($condition) == 1) {
            return false;
        }
        if (count($condition) == 2) {
            $condition = $condition[1];
        }
        $ops = array("enable", "disable", "delete");
        if (!(isset($_POST['op']) and in_array($_POST['op'], $ops))) {
            return false;
        }
        if ($_POST['op'] == "enable") {
            $update = array();
            $update['enable'] = 1;
            SqlQuery::update($name_table, $update, $condition);
        }
        if ($_POST['op'] == "disable") {
            $update = array();
            $update['enable'] = 0;
            SqlQuery::update($name_table, $update, $condition);
        }
        if ($_POST['op'] == "delete") {

            SqlQuery::delete($name_table, $condition);
        }
        return true;
    }

    static function run_parse($results, $nametable) {
        $table = TableConfig::get($nametable);
        if (count($table['fields'])) {
            foreach ($table['fields'] as $field) {

                $results = $field['obj']->parse($results);
            }
        }

        return $results;
    }

    public static function operation_update($name_table, $row, $id) {
        $update = array();
        $old_row = $row;
        $primarykey = "last_id";


        $row = RowModel::editFields($name_table, $row, true);

        if (is_array($row) and count($row)) {
            foreach ($row as $field) {
                $update[$field['name']] = $field['value'];
            }
            $sql_params = GlobalParams::get("sql_params");

            if (is_array($sql_params) and count($sql_params) > 0) {
                foreach ($sql_params as $key => $val) {
                    $update[$key] = $val;
                }
            }
            GlobalParams::set("sql_params", null);
        }


        $action = "";
        if (isset($_POST['action']) and is_string($_POST['action']) and (string) $_POST['action'] != "null") {
            $actions = TableConfig::actions();
            if (count($actions)) {
                foreach ($actions as $row) {

                    if ($row['value'] == (string) $_POST['action']) {
                        $action = json_encode($row);
                        break;
                    }
                }
            }
        }


        $result = false;

        if (count($update)) {
            $enable = 0;
            if (isset($_POST['enable'])) {
                $enable = 1;
            }
            $update['enable'] = $enable;
            $update['action'] = $action;
            if (\languages\models\LanguageHelp::is()) {
                $languages = \languages\models\LanguageHelp::getAll();
                if (isset($_POST['_lng']) and is_string($_POST['_lng']) and in_array($_POST['_lng'], $languages)) {
                    $update['_lng'] = $_POST['_lng'];
                } else {
                    $update['_lng'] = NULL;
                }
            }
            SqlQuery::update($name_table, $update, 'last_id="' . (int) $id . '"');
            $result = true;

            //  SqlModel::runAllOnEnd($old_row);
            SqlModel::runAllOnEnd($old_row, $name_table);
        }
        return $result;
    }

    public static function operation_add($name_table, $row, $id) {
        $array = array();

        $row = RowModel::editFields($name_table, $row, true);
        if (is_array($row) and count($row)) {
            foreach ($row as $field) {
                $array[$field['name']] = $field['value'];
            }
        }
        $sql_params = GlobalParams::get("sql_params");
        if (is_array($sql_params) and count($sql_params) > 0) {
            foreach ($sql_params as $key => $val) {
                $array[$key] = $val;
            }
        }
        $action = "";
        if (isset($_POST['action']) and is_string($_POST['action']) and (string) $_POST['action'] != "null") {
            $actions = TableConfig::actions();
            if (count($actions)) {
                foreach ($actions as $row) {
                    if ($row['value'] == (string) $_POST['action']) {
                        $action = json_encode($row);
                    }
                }
            }
        }

        GlobalParams::set("sql_params", null);

        $result = false;
        if (count($array)) {
            $enable = 0;
            if (isset($_POST['enable'])) {
                $enable = 1;
            }
            $array['enable'] = $enable;
            $array['action'] = $action;
            if (\languages\models\LanguageHelp::is()) {
                $languages = \languages\models\LanguageHelp::getAll();
                if (isset($_POST['_lng']) and is_string($_POST['_lng']) and in_array($_POST['_lng'], $languages)) {
                    $array['_lng'] = $_POST['_lng'];
                }
            }
            $result = \db\SqlQuery::insert($array, $name_table);


            $row = SqlQuery::get(array('last_id' => $result), $name_table);

            $update = array('sort' => $row['last_id']);
            \db\SqlQuery::update($name_table, $update, "last_id=" . $row['last_id']);

            SqlModel::runAllOnEnd($row, $name_table);
        }

        return $result;
    }

    public static function editFields($name_table, $array = array(), $update = false, $prefixname = "", $postfix = "") {

        $primarykey = "last_id";
        $table = \db\JsonQuery::get($name_table, "tables", "name");
        $original_row = $array;
        $tmp_fields = json_decode($table->fields, true);
        $fields = array();
        if (count($tmp_fields)) {
            foreach ($tmp_fields as $key => $field) {
                $field['name'] = $key;
                $field['option'] = $field['options'];
                $fields[] = $field;
            }
        }



        $result = array();


        if (count($fields)) {
            foreach ($fields as $field) {
                $option = array();
                if (isset($field['required']) and $field['required'] == 1) {
                    $field['required'] = true;
                }
                if (isset($field['option'])) {
                    $option = $field['option'];
                }
                $value = "";
                if (isset($array[$field['name']])) {
                    $value = $array[$field['name']];
                }
                if (!isset($field['showsearch'])) {
                    $field['showsearch'] = 0;
                }


                $fieldclass = '\\content\\fields\\' . ucfirst($field['type']);


                if (class_exists($fieldclass)) {
                    if (!isset($option['row'])) {
                        $option['row'] = $array;
                    }
                    if (!isset($option['field'])) {
                        $option['field'] = $field;
                    }
                    if (!isset($option['table'])) {
                        $option['table'] = $name_table;
                    }

                    $field_obj = new $fieldclass($value, $prefixname . $field['name'] . $postfix, $option, false, "", "", $name_table);


                    $tmp_arr = $field;
                    $tmp_arr['value'] = $value;
                    if ($update) {
                        if ($field_obj->isRunonEnd()) {
                            SqlModel::addToend(array('value' => $value, 'class' => $fieldclass, 'name' => $field['name'], 'option' => $option));
                        } else {

                            $tmp_arr['value'] = $field_obj->_set();

                            if (isset($field['unique']) and $field['unique'] == 1) {
                                $unique_query = new Query();
                                $cond = array("=", $field['name'], $tmp_arr['value']);
                                if (isset($original_row['last_id'])) {
                                    $cond = array('and', array("=", $field['name'], $tmp_arr['value']), array('!=', 'last_id', $original_row['last_id']));
                                }
                                $unique_query->select($field['name'])->from($name_table)->where($cond);
                                if (isset($array['__pk__'])) {
                                    $unique_query->andWhere(array("!=", $primarykey, $array['last_id']));
                                }
                                if ($unique_query->count() > 0) {
                                    Notify::add("Значение " . $tmp_arr['value'] . " поля " . $field['title'] . " уже есть в базе", "error");
                                    //GlobalParams::$helper->returnback();
                                    return false;
                                }
                            }
                            if (is_null($tmp_arr['value']) and $field['required']) {
                                $session = GlobalParams::$session;
                                $array = $session->get("notifys");
                                if (!(isset($array) and is_array($array) and count($array) > 0)) {
                                    Notify::add("Вы не заполнили поле " . $field['title'], "error");
                                }

                                // GlobalParams::$helper->returnback();
                                return false;
                            }
                        }
                    } else {
                        $tmp_arr['input'] = $field_obj->get();
                    }


                    if (!$field_obj->isHidden()) {
                        $result[] = $tmp_arr;
                    }
                }
                if ($field['name'] == "content") {
                    
                }
            }
        }

        return $result;
    }

}
