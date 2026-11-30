<?php

namespace content\models;

use db\SqlQuery;
use plugsystem\GlobalParams;
use plugsystem\models\NotifyModel;
use yii\db\Connection;
use Yii;
use yii\db\Query;

class SqlModel {

    public static function getTableTitle($nametable) {
        $query = new Query;
// compose the query

        $query->select("*")->from("listtables")->where(array('name' => $nametable));
        return $query->one();
    }

    public static function operation_add($name_table, $row, $id) {
        $array = array();

        $row = SqlModel::getEditFields($name_table, $row, true);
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
        GlobalParams::set("sql_params", null);

        $result = false;
        if (count($array)) {
            $result = SqlModel::insert($array, $name_table);
            $row = SqlModel::get($name_table, $result);
            SqlModel::runAllOnEnd($row);
        }

        return $result;
    }

    public static function isReturn($table) {
        $classname = '\\content\\tables\\' . ucfirst($table) . "Table";
        $result = false;

        if (class_exists($classname) and method_exists($classname, 'isReturn')) {
            $result = (bool) call_user_func($classname . '::isReturn');
        }

        return $result;
    }

    public static function insert($array, $name_table) {
        return SqlQuery::insert($array, $name_table);
    }

    public static function operation_update($name_table, $row, $id) {
        $update = array();
        $old_row = $row;
        $primarykey = SqlModel::getPrimaryKey($name_table);
        if (isset($row[$primarykey])) {
            $row['__pk__'] = $row[$primarykey];
        }
        $row = SqlModel::getEditFields($name_table, $row, true);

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



        $result = false;
        if (count($update)) {
            SqlModel::update($name_table, $update, $primarykey . '="' . (int) $id . '"');
            $result = true;

            SqlModel::runAllOnEnd($old_row);
        }
        return $result;
    }

    public static function update($nametable, $update, $condition) {
        SqlQuery::update($nametable, $update, $condition);
    }

    public static function getEditFields($name_table, $array = array(), $update = false) {
        $classname = '\\content\\tables\\' . ucfirst($name_table) . "Table";
        $primarykey = SqlModel::getPrimaryKey($name_table);
        $fields = array();
        if (!class_exists($classname)) {
            $columns = array();
            $schema = Yii::$app->db->getSchema();
            $table = $schema->getTableSchema($name_table);
            if (count($table->columns) > 0) {
                foreach ($table->columns as $column) {
                    if ((!$column->autoIncrement)) {
                        $tmp = array('type' => 'stroka', 'name' => $column->name, 'title' => $column->name);
                        $columns[] = $tmp;
                    }
                }
            }
            $fields = $columns;
        } else {
            $fields = call_user_func($classname . '::getEditFields');
        }
        $result = array();


        if (count($fields)) {
            foreach ($fields as $field) {
                $option = array();
                if (!isset($field['required'])) {
                    $field['required'] = true;
                }
                if (isset($field['option'])) {
                    $option = $field['option'];
                }
                $value = "";
                if (isset($array[$field['name']])) {
                    $value = $array[$field['name']];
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
                    $field_obj = new $fieldclass($value, $field['name'], $option);


                    $tmp_arr = $field;
                    $tmp_arr['value'] = $value;
                    if ($update) {
                        if ($field_obj->isRunonEnd()) {
                            SqlModel::addToend(array('value' => $value, 'class' => $fieldclass, 'name' => $field['name'], 'option' => $option));
                        } else {
                            $tmp_arr['value'] = $field_obj->_set();
                            if (isset($field['unique']) and $field['unique'] == true) {
                                $unique_query = new Query();

                                $unique_query->select($field['name'])->from($name_table)->where(array("=", $field['name'], $tmp_arr['value']));
                                if (isset($array['__pk__'])) {
                                    $unique_query->andWhere(array("!=", $primarykey, $array['__pk__']));
                                }
                                if ($unique_query->count() > 0) {
                                    NotifyModel::add("Значение " . $tmp_arr['value'] . " поля " . $field['title'] . " уже есть в базе");
                                    //GlobalParams::$helper->returnback();
                                    return false;
                                }
                            }
                            if (is_null($tmp_arr['value']) and $field['required']) {
                                $session = GlobalParams::$session;
                                $array = $session->get("notifys");
                                if (!(isset($array) and is_array($array) and count($array) > 0)) {
                                    NotifyModel::add("Вы не заполнили поле " . $field['title']);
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

    public static function clearEnd() {
        GlobalParams::set("on_end_run", array());
    }

    public static function runAllOnEnd($row, $tablename) {
        $on_end_run = GlobalParams::get("on_end_run");
        if (is_array($on_end_run) and count($on_end_run)) {
            foreach ($on_end_run as $run) {

                $fieldclass = $run['class'];
                $option = $run['option'];
                $option['row'] = $row;
                $name = $run['name'];
                $value = $run['value'];
                $field_obj = new $fieldclass($value, $name, $option, false, "", "", $tablename);
                $field_obj->_set();
            }
        }
        SqlModel::clearEnd();
    }

    public static function addToend($field) {
        $on_end_run = GlobalParams::get("on_end_run");
        if (!is_array($on_end_run)) {
            $on_end_run = array();
        }
        $on_end_run[] = $field;
        GlobalParams::set("on_end_run", $on_end_run);
    }

    public static function getFields($name_table) {
        $classname = '\\content\\tables\\' . ucfirst($name_table) . "Table";

        if (!class_exists($classname)) {
            $columns = array();
            $schema = Yii::$app->db->getSchema();
            $table = $schema->getTableSchema($name_table);
            if (count($table->columns) > 0) {
                foreach ($table->columns as $column) {
                    if ((!$column->autoIncrement)) {
                        $array = array('name' => $column->name, 'title' => $column->name);
                        $columns[] = $array;
                    }
                }
            }
            return $columns;
        } else {
            $result = call_user_func($classname . '::getFields');
            return $result;
        }
    }

    public static function delete($name_table, $id) {
        $primarykey = SqlModel::getPrimaryKey($name_table);
        SqlQuery::delete($name_table, array($primarykey => (int) $id));
    }

    public static function get($name_table, $id, $can = true) {
        $classname = '\\content\\tables\\' . ucfirst($name_table) . "Table";
        if (class_exists($classname) and method_exists($classname, 'get') and $can) {
            return call_user_func_array($classname . '::get', array('id' => $id));
        } else {
            $primarykey = SqlModel::getPrimaryKey($name_table);
            $query = new Query;
// compose the query

            $query->select("*")->from($name_table)->where(array($primarykey => (int) $id));
            return $query->one();
        }
    }

    public static function getPrimaryKey($name_table) {
        $classname = '\\content\\tables\\' . ucfirst($name_table) . "Table";

        if (!class_exists($classname)) {
            $columns = array();
            $schema = Yii::$app->db->getSchema();
            $table = $schema->getTableSchema($name_table);
            if (count($table->columns) > 0) {
                foreach ($table->columns as $column) {
                    if (($column->autoIncrement)) {
                        return $column->name;
                    }
                }
            }
            return $columns;
        } else {
            return call_user_func($classname . '::getPrimaryKey');
        }
    }

    public static function all($tablename) {
        $classname = '\\content\\tables\\' . ucfirst($tablename) . "Table";


        if (!class_exists($classname) or ( class_exists($classname) and ! method_exists($classname, 'all'))) {
            $query = new Query;
            // compose the query
            $query->select("*")
                    ->from($tablename);
            // build and execute the query
            $rows = $query->all();

            $result = array();
            $result = $rows;

            $primarykey = SqlModel::getPrimaryKey($tablename);
            if (count($result)) {
                foreach ($result as $key => $row) {
                    $row['_pk_'] = $row[$primarykey];
                    $result[$key] = $row;
                }
            }
        } else {
            $result = call_user_func($classname . '::all');
        }
        return $result;
    }

    public static function getAll($tablename, $offset, $limit) {
        $classname = '\\content\\tables\\' . ucfirst($tablename) . "Table";


        if (!class_exists($classname) or ( class_exists($classname) and ! method_exists($classname, 'getAll'))) {
            $query = new Query;
// compose the query
            $query->select("*")
                    ->from($tablename)
                    ->limit($limit);
            $query->offset($offset);
// build and execute the query
            $rows = $query->all();


            $count = $query->count();
            $result = array();
            $result['rows'] = $rows;
            $result['count'] = $count;
            $result['current'] = $offset + $limit;
            $primarykey = SqlModel::getPrimaryKey($tablename);
            if (count($result['rows'])) {
                foreach ($result['rows'] as $key => $row) {
                    $row['_pk_'] = $row[$primarykey];
                    $result['rows'][$key] = $row;
                }
            }
        } else {
            $result = call_user_func_array($classname . '::getAll', array('offset' => $offset, 'limit' => $limit));
            $primarykey = SqlModel::getPrimaryKey($tablename);
            if (count($result['rows'])) {
                foreach ($result['rows'] as $key => $row) {
                    $row['_pk_'] = $row[$primarykey];
                    $result['rows'][$key] = $row;
                }
            }
        }


        return $result;
    }

}
