<?php

namespace content\models;

use Yii;
use yii\db\Query;
use Lazer\Classes\Database as Lazer;

class TableConfig {

    static function actions() {
        \plugsystem\models\EventModel::run('array_of_actions', array());
        $result = \plugsystem\GlobalParams::get("actions_array");
        if (!is_array($result)) {
            $result = array();
        }
        return $result;
    }

    static function getAdminAccess() {

        $admin_access = \plugsystem\GlobalParams::get("admin_access");
        if (!is_array($admin_access)) {
            $admin_access = array();
        }

        $admin_access['allcontent'] = array('name' => 'allcontent', "title" => "Все разделы контента");
        $blocks = \db\JsonQuery::all("tables");
        if (count($blocks)) {
            foreach ($blocks as $block) {
                $admin_access['content_' . $block->name] = array('name' => 'content_' . $block->name, "title" => "Раздел " . $block->title);
            }
        }


        \plugsystem\GlobalParams::set("admin_access", $admin_access);
    }

    static function addField($table, $key, $field) {
        /*
          ALTER TABLE `cms`.`team`
          ADD COLUMN `add` VARCHAR(45) NULL AFTER `content`;

         */
        $class = "\\content\\fields\\" . $field['type'];

        $obj = new $class($key, $key);
        $additional_sql = $obj->_raw_create_sql();

        $sql = ' ALTER TABLE `' . $table->name . '`
          ADD COLUMN ' . $additional_sql . ' AFTER `last_id`;';
        $connection = \Yii::$app->getDb();
        $command = $connection->createCommand($sql);

        $result = $command->execute();
    }

    static function deleteField($table, $field) {
        if (count($table['fields']) == 1) {
            \plugcomponents\Notify::add("Вы не можете удалить единственное поле!");
            return false;
        }
        unset($table['fields'][$field]);
        $object = \db\JsonQuery::get($table['name'], "tables", "name");
        $object->fields = json_encode($table['fields']);


        $sql = 'ALTER TABLE `' . $table['name'] . '` 
DROP COLUMN `' . $field . '`;';
        $connection = \Yii::$app->getDb();
        $command = $connection->createCommand($sql);

        $result = $command->execute();
        $object->save();
    }

    static function delete($nametable) {
        $table = TableConfig::get($nametable);
        Lazer::table('tables')->where('name', '=', $nametable)->find()->delete();


        if (is_null($table)) {
            return false;
        }
        //\db\SqlQuery::delete($nametable, array());
        Yii::$app->db->createCommand()->dropTable($nametable)->execute();
    }

    static function edit($row) {

        $table = \db\JsonQuery::get($row['name'], "tables", "name");

        if ((isset($_POST['count']) and is_numeric($_POST['count']) and (int) $_POST['count'] > 0)) {
            $table->count = (int) $_POST['count'];
        }
        if ((isset($_POST['title']) and is_string($_POST['title']) and strlen($_POST['title']) > 0)) {
            $table->title = strip_tags($_POST['title']);
        }
        if (isset($_POST['sort']) and $_POST['sort'] == "arrow_sort") {
            $table->sort_field = "arrow_sort";
        }
        if (isset($_POST['sort']) and isset($row['fields'][$_POST['sort']])) {
            $table->sort_field = $_POST['sort'];
        }

        if (isset($_POST['sort_type']) and $_POST['sort_type'] == "ASC") {
            $table->sort_type = "ASC";
        }

        if (isset($_POST['sort_type']) and $_POST['sort_type'] == "DESC") {
            $table->sort_type = "DESC";
        }

        $fields = json_decode($table->fields, true);
        if (count($row['fields'])) {
            foreach ($row['fields'] as $field_name => $field) {
                $field['name'] = $field_name;
                $fields[$field['name']]['showinlist'] = 0;
                if (isset($_POST['fields'][$field['name']]['showinlist'])) {
                    $fields[$field['name']]['showinlist'] = 1;
                }
                $fields[$field['name']]['showsearch'] = 0;
                if (isset($_POST['fields'][$field['name']]['showsearch'])) {
                    $fields[$field['name']]['showsearch'] = 1;
                }
                $fields[$field['name']]['unique'] = 0;
                if (isset($_POST['fields'][$field['name']]['unique'])) {
                    $fields[$field['name']]['unique'] = 1;
                }

                if ((isset($_POST['fields'][$field['name']]['title']) and is_string($_POST['fields'][$field['name']]['title']) and strlen($_POST['fields'][$field['name']]['title']) > 0)) {
                    $fields[$field['name']]['title'] = strip_tags($_POST['fields'][$field['name']]['title']);
                }
                $order = 1;
                if (isset($_POST['fields'][$field['name']]['order']) and is_numeric($_POST['fields'][$field['name']]['order']) and (int) $_POST['fields'][$field['name']]['order'] >= 0) {
                    $order = (int) $_POST['fields'][$field['name']]['order'];
                }

                $fields[$field['name']]['order'] = $order;
                $required = 0;
                if (isset($_POST['fields'][$field['name']]['required'])) {
                    $required = 1;
                }
                $fields[$field['name']]['required'] = $required;
                if (count($field['config'])) {
                    foreach ($field['config'] as $key => $conf) {

                        if ($conf['type'] == "bool") {
                            $fields[$field['name']]['options'][$key] = false;
                            if (isset($_POST['fields'][$field['name']]['options'][$key])) {
                                $fields[$field['name']]['options'][$key] = true;
                            }
                        } else if ($conf['type'] == "int") {
                            if (!(isset($_POST['fields'][$field['name']]['options'][$key]) and is_numeric($_POST['fields'][$field['name']]['options'][$key]) and (int) $_POST['fields'][$field['name']]['options'][$key] >= 0)) {
                                
                            } else {
                                $fields[$field['name']]['options'][$key] = (int) $_POST['fields'][$field['name']]['options'][$key];
                            }
                        } else if ($conf['type'] == "text") {
                            if (!(isset($_POST['fields'][$field['name']]['options'][$key]) and is_string($_POST['fields'][$field['name']]['options'][$key]) and strlen($_POST['fields'][$field['name']]['options'][$key]) > 0)) {
                                // $fields[$field['name']]['options'][$key] = null;
                            } else {
                                $fields[$field['name']]['options'][$key] = $_POST['fields'][$field['name']]['options'][$key];
                            }
                        } else if ($conf['type'] == "select") {

                            if (!(isset($_POST['fields'][$field['name']]['options'][$key]))) {
                                //$fields[$field['name']]['options'][$key] = null;
                            } else {

                                if (isset($conf['options'])) {
                                    foreach ($conf['options'] as $option) {
                                        if ((string) $option['value'] == (string) $_POST['fields'][$field['name']]['options'][$key]) {
                                            $fields[$field['name']]['options'][$key] = $_POST['fields'][$field['name']]['options'][$key];
                                            break;
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }

        if (isset($_POST['newfields']) and is_array($_POST['newfields']) and count($_POST['newfields'])) {
            foreach ($_POST['newfields'] as $field) {
                $options = array();
                if (!(isset($field['name']) and is_string($field['name']) and preg_match('/^\w{2,}$/', $field['name']))) {
                    \plugcomponents\Notify::add("Имя поля должно содержать только латинские буквы и быть не меньше 3 символов", "error");
                    return false;
                }
                $field['name'] = strtolower($field['name']);


                if (isset($fields[$field['name']])) {
                    \plugcomponents\Notify::add("Поле с именем " . $field['name'] . " уже существует!", "error");
                    return false;
                }

                if (!(isset($field['title']) and is_string($field['title']) and strlen($field['title']) > 0)) {
                    \plugcomponents\Notify::add("Вы не ввели заголовок поля для " . $field['name'], "error");
                    return false;
                }
                $row = null;
                if (!(isset($field['type']) and is_string($field['type']) and strlen($field['type']) > 0) and class_exists("\\content\fields\\" . $field['type'])) {

                    \plugcomponents\Notify::add("Тип поля  " . $field['type'] . " не найден", "error");
                    return false;
                }


                if (isset($field['type']) and is_string($field['type']) and strlen($field['type']) > 0) {
                    $row = TableConfig::getField($field['type'], $table->name);
                }
                if (is_null($row)) {
                    \plugcomponents\Notify::add("Тип поля  " . $field['type'] . " не найден", "error");
                    return false;
                }

                if (!is_array($row)) {
                    \plugcomponents\Notify::add("Тип поля не найден!", "error");
                    return false;
                }
                $showinlist = 0;
                if (isset($field['showinlist'])) {
                    $showinlist = 1;
                }
                $showsearch = 0;
                if (isset($field['showsearch'])) {
                    $showsearch = 1;
                }
                $required = 0;
                if (isset($field['required'])) {
                    $required = 1;
                }


                $unique = 0;
                if (isset($field['unique'])) {
                    $unique = 1;
                }


                $order = 1;
                if (isset($field['order']) and is_numeric($field['order']) and (int) $field['order'] >= 0) {
                    $order = (int) $field['order'];
                }
                $fields[$field['name']] = array('unique' => $unique, 'showsearch' => $showsearch, 'order' => $order, 'required' => $required, 'showinlist' => $showinlist, 'title' => $field['title'], 'type' => $field['type'], 'options' => array());
                if (count($row['config'])) {
                    foreach ($row['config'] as $key => $conf) {
//                        if (!isset($field['options'][$key])) {
//                            \plugcomponents\Notify::add("Вы не ввели параметр " . $key . " для поля " . $field['name'], "error");
//                            return false;
//                        }
                        $fields[$field['name']]['options'][$key] = null;
                        if ($conf['type'] == "bool") {
                            $fields[$field['name']]['options'][$key] = false;
                            if (isset($field['options'][$key])) {
                                $fields[$field['name']]['options'][$key] = true;
                            }
                        } else if ($conf['type'] == "int") {

                            if (!(isset($field['options'][$key]) and is_numeric($field['options'][$key]) and (int) $field['options'][$key] >= 0)) {
                                $fields[$field['name']]['options'][$key] = null;
                            } else {
                                $fields[$field['name']]['options'][$key] = (int) $field['options'][$key];
                            }
                        } else if ($conf['type'] == "text") {
                            if (!(isset($field['options'][$key]) and is_string($field['options'][$key]) and strlen($field['options'][$key]) >= 0)) {
                                $fields[$field['name']]['options'][$key] = null;
                            } else {
                                $fields[$field['name']]['options'][$key] = $field['options'][$key];
                            }
                        } else if ($conf['type'] == "select") {
                            if (!(isset($field['options'][$key]))) {
                                $fields[$field['name']]['options'][$key] = null;
                            } else {

                                if (isset($conf['options'])) {
                                    foreach ($conf['options'] as $option) {
                                        if ((string) $option['value'] == (string) $field['options'][$key]) {
                                            $fields[$field['name']]['options'][$key] = $field['options'][$key];
                                            break;
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
                TableConfig::addField($table, $field['name'], $fields[$field['name']]);
            }
        }

        $table->fields = json_encode($fields);
        $table->save();
        return true;
    }

    static function add() {
        if (!(isset($_POST['count']) and is_numeric($_POST['count']) and (int) $_POST['count'] > 0)) {
            \plugcomponents\Notify::add("Вы не указали количество на странице", "error");
            return false;
        }

        if (!(isset($_POST['name']) and is_string($_POST['name']) and preg_match('/^\w{2,}$/', $_POST['name']))) {
            \plugcomponents\Notify::add("Имя таблицы должно содержать только латинские буквы и быть не меньше 3 символов", "error");
            return false;
        }

        if (!(isset($_POST['title']) and is_string($_POST['title']) and strlen($_POST['title']) > 0)) {
            \plugcomponents\Notify::add("Вы не ввели заголовок таблицы", "error");
            return false;
        }

        $_POST['name'] = strtolower($_POST['name']);
        $table = \db\JsonQuery::get($_POST['name'], "tables", "name");
        if (is_object($table)) {
            \plugcomponents\Notify::add("Таблица с именем " . $_POST['name'] . " уже существует!", "error");
            return false;
        }
        $fields = array();

        if (isset($_POST['fields']) and is_array($_POST['fields']) and count($_POST['fields'])) {
            foreach ($_POST['fields'] as $field) {
                $options = array();
                if (!(isset($field['name']) and is_string($field['name']) and preg_match('/^\w{2,}$/', $field['name']))) {
                    \plugcomponents\Notify::add("Имя поля должно содержать только латинские буквы и быть не меньше 3 символов", "error");
                    return false;
                }
                $field['name'] = strtolower($field['name']);
                if (isset($fields[$field['name']])) {
                    \plugcomponents\Notify::add("Поле с именем " . $field['name'] . " уже существует!", "error");
                    return false;
                }

                if (!(isset($field['title']) and is_string($field['title']) and strlen($field['title']) > 0)) {
                    \plugcomponents\Notify::add("Вы не ввели заголовок поля для " . $field['name'], "error");
                    return false;
                }
                $row = null;
                if (!(isset($field['type']) and is_string($field['type']) and strlen($field['type']) > 0) and class_exists("\\content\fields\\" . $field['type'])) {

                    \plugcomponents\Notify::add("Тип поля  " . $field['type'] . " не найден", "error");
                    return false;
                }


                if (isset($field['type']) and is_string($field['type']) and strlen($field['type']) > 0) {
                    $row = TableConfig::getField($field['type'], $_POST['name']);
                }
                if (is_null($row)) {
                    \plugcomponents\Notify::add("Тип поля  " . $field['type'] . " не найден", "error");
                    return false;
                }

                if (!is_array($row)) {
                    \plugcomponents\Notify::add("Тип поля не найден!", "error");
                    return false;
                }
                $showinlist = 0;
                if (isset($field['showinlist'])) {
                    $showinlist = 1;
                }
                $showsearch = 0;
                if (isset($field['showsearch'])) {
                    $showsearch = 1;
                }
                $required = 0;
                if (isset($field['required'])) {
                    $required = 1;
                }
                $unique = 0;
                if (isset($field['unique'])) {
                    $unique = 1;
                }
                $order = 1;
                if (isset($field['order']) and is_numeric($field['order']) and (int) $field['order'] >= 0) {
                    $order = (int) $field['order'];
                }
                $fields[$field['name']] = array('unique' => $unique, 'showsearch' => $showsearch, 'order' => $order, 'required' => $required, 'showinlist' => $showinlist, 'title' => $field['title'], 'type' => $field['type'], 'options' => array());
                if (count($row['config'])) {
                    foreach ($row['config'] as $key => $conf) {
//                        if (!isset($field['options'][$key])) {
//                            \plugcomponents\Notify::add("Вы не ввели параметр " . $key . " для поля " . $field['name'], "error");
//                            return false;
//                        }
                        $fields[$field['name']]['options'][$key] = null;
                        if ($conf['type'] == "bool") {
                            $fields[$field['name']]['options'][$key] = false;
                            if (isset($field['options'][$key])) {
                                $fields[$field['name']]['options'][$key] = true;
                            }
                        } else if ($conf['type'] == "int") {

                            if (!(isset($field['options'][$key]) and is_numeric($field['options'][$key]) and (int) $field['options'][$key] >= 0)) {
                                $fields[$field['name']]['options'][$key] = null;
                            } else {
                                $fields[$field['name']]['options'][$key] = (int) $field['options'][$key];
                            }
                        } else if ($conf['type'] == "text") {
                            if (!(isset($field['options'][$key]) and is_string($field['options'][$key]) and strlen($field['options'][$key]) >= 0)) {
                                $fields[$field['name']]['options'][$key] = null;
                            } else {
                                $fields[$field['name']]['options'][$key] = $field['options'][$key];
                            }
                        } else if ($conf['type'] == "select") {
                            if (!(isset($field['options'][$key]))) {
                                $fields[$field['name']]['options'][$key] = null;
                            } else {

                                if (isset($conf['options'])) {
                                    foreach ($conf['options'] as $option) {
                                        if ((string) $option['value'] == (string) $field['options'][$key]) {
                                            $fields[$field['name']]['options'][$key] = $field['options'][$key];
                                            break;
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }

        if (count($fields) == 0) {
            \plugcomponents\Notify::add("Вы не добавили ни одного поля!", "error");
            return false;
        }

        $newtable = \db\JsonQuery::insert("tables");
        $newtable->name = $_POST['name'];
        $newtable->fields = json_encode($fields);
        $newtable->title = strip_tags($_POST['title']);
        $newtable->count = (int) $_POST['count'];
        $newtable->sort_field = "arrow_sort";
        $newtable->sort_type = "ASC";
        TableConfig::createTable($newtable);

        $newtable->save();

        return true;
    }

    static function createTable($table) {
        $fields = json_decode($table->fields, true);
        $additional_sql = "";

        foreach ($fields as $key => $field) {


            $class = "\\content\\fields\\" . $field['type'];

            $obj = new $class($key, $key);
            $additional_sql .= $obj->_raw_create_sql() . ",";
        }

        $sql = 'CREATE TABLE `' . $table->name . '` (
  `last_id` INT NOT NULL AUTO_INCREMENT,
  ' . $additional_sql . '
  `sort` INT NULL,`_lng` VARCHAR(200)  NULL,
   `action` BLOB NULL,
  `enable` INT NULL DEFAULT 0,
  PRIMARY KEY (`last_id`));';
        $connection = \Yii::$app->getDb();
        $command = $connection->createCommand($sql);

        $result = $command->execute();
    }

    static function isExist($nametable) {
        $table = \db\JsonQuery::get($nametable, "tables", "name");
        if (is_object($table)) {
            return true;
        }
        return false;
    }

    static function fields() {
        $result = array();
        $files = scandir(\plugsystem\GlobalParams::getDocumentRoot() . "/frame/plugins/content/fields/");
        if (count($files)) {
            foreach ($files as $file) {
                $tmp = str_replace(".php", "", $file);
                if ($file != $tmp) {
                    $class = "\\content\\fields\\" . $tmp;
                    $obj = new $class("test", "test");
                    $result[] = array('name' => $tmp, 'title' => $obj->getFieldTitle());
                }
            }
        }
        return $result;
    }

    static function eventTypes() {
        \plugsystem\models\EventModel::run("load_types_block", array());
        $result = \plugsystem\GlobalParams::get("load_types_block");
        if (!is_array($result)) {
            $result = array();
        }

        return $result;
    }

    static function listTypes() {
        $result = \plugsystem\GlobalParams::get("load_types_block");
        if (!is_array($result)) {
            $result = array();
        }
        $tables = \db\JsonQuery::all("tables");

        if (count($tables)) {
            foreach ($tables as $table) {
                $fields = json_decode($table->fields, true);
                $id = $table->name . "_list";
                $result[] = array('id' => $id, 'class' => '\\content\models\\ContentBlock', 'op' => $table->name, 'value' => 'list', "title" => 'Список раздела ' . $table->title);
                $model = new DynamicTables($table->name);
                $data = $model->all();
                $fields = $model->getFieldsinList();
                if (count($data['rows'])) {
                    foreach ($data['rows'] as $row) {
                        $title = "";
                        if (count($fields)) {
                            foreach ($fields as $field) {

                                if (!is_array($row[$field['name']])) {
                                    $title .= " " . $row[$field['name']];
                                }
                            }
                            $id = $table->name . "_one_" . $row['last_id'];
                            $result[] = array('id' => $id, 'class' => '\\content\models\\ContentBlock', 'op' => $table->name, 'value' => $row['last_id'], "title" => 'Раздел  ' . $table->title . " Документ " . $title);
                        }
                    }
                }
            }
        }


        \plugsystem\GlobalParams::set("load_types_block", $result);
    }

    static function event() {
        $result = \plugsystem\GlobalParams::get("load_types");
        if (!is_array($result)) {
            $result = array();
        }
        $tables = \db\JsonQuery::all("tables");

        if (count($tables)) {
            foreach ($tables as $table) {
                $fields = json_decode($table->fields, true);
                $path_to_template = \plugsystem\GlobalParams::getDocumentRoot() . "/themefrontend/plugin/content/";

                if (file_exists($path_to_template . "" . $table->name . "_list.php")) {
                    $result[] = array('value' => '/content/' . $table->name . "/index", "title" => 'Список раздела ' . $table->title);
                    if (\languages\models\LanguageHelp::is()) {
                        $languages = \languages\models\LanguageHelp::getAll();
                        foreach ($languages as $language) {
                            $result[] = array('value' => "/" . $language . '/content/' . $table->name . "/index", "title" => 'Список раздела ' . $table->title . "(Язык " . $language . ")");
                        }
                    }
                }
                $model = new DynamicTables($table->name);
                $data = $model->all();
                $fields = $model->getFieldsinList();
                if (count($data['rows'])) {
                    foreach ($data['rows'] as $row) {
                        $title = "";
                        if (count($fields)) {
                            foreach ($fields as $field) {
                                if (isset($row[$field['name']]) and ! is_array($row[$field['name']])) {
                                    $title .= " " . $row[$field['name']];
                                }
                            }
                            if (file_exists($path_to_template . "" . $table->name . "_one.php")) {
                                $result[] = array('value' => '/content/' . $table->name . "/" . $row['last_id'], "title" => 'Раздел  ' . $table->title . " Документ " . $title);
                            }
                        }
                    }
                }
            }
        }


        \plugsystem\GlobalParams::set("load_types", $result);
    }

    static function get($table) {
        $row = \db\JsonQuery::get($table, "tables", "name");
        if (!is_object($row)) {
            return null;
        } else {
            $row = array('sort_field' => $row->sort_field, 'sort_type' => $row->sort_type, 'name' => $row->name, 'count' => $row->count, 'title' => $row->title, 'fields' => $row->fields);

            $row['fields'] = json_decode($row['fields'], true);


            foreach ($row['fields'] as $key => $field) {
                $tmp = TableConfig::getFieldbyName($key, $table);

                $row['fields'][$key]['type_name'] = $tmp['title'];
                $row['fields'][$key]['config'] = $tmp['config'];
                $row['fields'][$key]['obj'] = $tmp['obj'];
            }
        }
        return $row;
    }

    static function getFieldbyName($name, $tablename = "") {
        $row = \db\JsonQuery::get($tablename, "tables", "name");
        $fields = json_decode($row->fields, true);
        $return = null;

        if (count($fields)) {
            foreach ($fields as $key => $row) {
                if ($key == $name) {
                    $options = array();
                    if (isset($row['options'])) {
                        $options = $row['options'];
                    }

                    $class = "\\content\\fields\\" . $row['type'];
                    $obj = new $class("", $key, $options, $required = false, $placeholder = "", $css_class = "", $tablename);
                    $tmp = $obj->getConfigOptions();

                    $array = array();
                    $array = $row;
                    $row['name'] = $key;
                    $row['title'] = $obj->getFieldTitle();
                    $row['config'] = $tmp;
                    $row['obj'] = $obj;

                    $return = $row;
                    break;
                }
            }
        }
        return $return;
    }

    static function getField($name) {

        $return = null;
        $result = TableConfig::fields();
        if (count($result)) {
            foreach ($result as $row) {
                if ($row['name'] == $name) {
                    $options = array();
                    if (isset($row['options'])) {
                        $options = $row['options'];
                    }

                    $class = "\\content\\fields\\" . $name;
                    $obj = new $class("test", $row['name']);
                    $tmp = $obj->getConfigOptions();
                    $array = array();
                    $array = $row;
                    $array['name'] = $row['name'];
                    $array['config'] = $tmp;
                    $array['obj'] = $tmp;
                    $return = $array;
                    break;
                }
            }
        }
        return $return;
    }

}
