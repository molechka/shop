<?php

namespace forms\models;

use Yii;
use yii\db\Query;
use content\models\TableConfig;
use Lazer\Classes\Database as Lazer;

class FormConfig {

    static function saveNotify($row) {
        $form = \db\JsonQuery::get((int) $row['id'], "forms", "id");
        if (isset($_POST['notify']) and is_string($_POST['notify'])) {
            $form->notify = $_POST['notify'];
        }

        $form->save();
    }

    static function listTypes() {
        $result = \plugsystem\GlobalParams::get("load_types_block");
        if (!is_array($result)) {
            $result = array();
        }
        $tables = \db\JsonQuery::all("forms");

        if (count($tables)) {
            foreach ($tables as $table) {

                $id = $table->id . "_form";
                $result[] = array('id' => $id, 'class' => '\\forms\models\\FormBlock', 'op' => $table->id, 'value' => 'show', "title" => 'Форма ' . $table->title);
            }
        }


        \plugsystem\GlobalParams::set("load_types_block", $result);
    }

    static function getAdminAccess() {

        $admin_access = \plugsystem\GlobalParams::get("admin_access");
        if (!is_array($admin_access)) {
            $admin_access = array();
        }
        $admin_access['forms_create'] = array('name' => 'forms_create', "title" => "Создание форм");
        $admin_access['forms_delete'] = array('name' => 'forms_delete', "title" => "Удаление форм");
        $admin_access['forms_see'] = array('name' => 'forms_see', "title" => "Просмотр форм");
        $blocks = \db\JsonQuery::all("forms");
        if (count($blocks)) {
            foreach ($blocks as $block) {
                $admin_access['forms_' . $block->id] = array('name' => 'forms_' . $block->id, "title" => "Доступ к форме " . $block->title);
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

        $sql = ' ALTER TABLE `' . $table . '`
          ADD COLUMN ' . $additional_sql . ' AFTER `last_id`;';
        $connection = \Yii::$app->getDb();
        $command = $connection->createCommand($sql);

        $result = $command->execute();
    }

    static function getArrayOfActions() {

        $result = \plugsystem\GlobalParams::get("actions_array");
        if (!is_array($result)) {
            $result = array();
        }
        $rows = \db\JsonQuery::all("forms");
        if (count($rows)) {
            foreach ($rows as $row) {
                $tmp = array();
                $tmp['namespace'] = "\\forms\models\\FormModel";
                $tmp['static_method'] = "load";
                $tmp['title'] = "Показывать форму " . $row->title;
                $tmp['id'] = $row->id;
                $tmp['value'] = "form" . $tmp['id'];
                $result[] = $tmp;
            }
        }

        \plugsystem\GlobalParams::set("actions_array", $result);
    }

    static function delete($id) {
        $table = FormConfig::get($id);

        if (is_null($table)) {
            return false;
        }
        if ($table['type'] == "mysql") {
            try {
                Yii::$app->db->createCommand()->dropTable("forms" . $table['id'])->execute();
            } catch (\Exception $e) {
                
            }
        }
        Lazer::table('forms')->where('id', '=', $table['id'])->find()->delete();
    }

    static function edit($row) {

        $form_table = $row['table'];
        $type_table = $row['type'];
        $form = \db\JsonQuery::get((int) $row['id'], "forms", "id");


        if ((isset($_POST['title']) and is_string($_POST['title']) and strlen($_POST['title']) > 0)) {
            $form->title = strip_tags($_POST['title']);
        }

        if ((isset($_POST['email']) and is_string($_POST['email']) and filter_var($_POST['email'], FILTER_VALIDATE_EMAIL))) {
            $form->email = strtolower($_POST['email']);
        }


        if (\admins\models\AdminAuth::isRoot()) {
            $fields = json_decode($form->fields, true);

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
                    $fields[$field['name']]['required'] = 0;

                    if (isset($_POST['fields'][$field['name']]['required'])) {
                        $fields[$field['name']]['required'] = 1;
                    }

                    if (isset($_POST['fields'][$field['name']]['placeholder']) and is_string($_POST['fields'][$field['name']]['placeholder'])) {
                        $fields[$field['name']]['placeholder'] = strip_tags($_POST['fields'][$field['name']]['placeholder']);
                    }
                    if (isset($_POST['fields'][$field['name']]['css_class']) and is_string($_POST['fields'][$field['name']]['css_class'])) {
                        $fields[$field['name']]['css_class'] = strip_tags($_POST['fields'][$field['name']]['css_class']);
                    }



                    if ((isset($_POST['fields'][$field['name']]['title']) and is_string($_POST['fields'][$field['name']]['title']) and strlen($_POST['fields'][$field['name']]['title']) > 0)) {
                        $fields[$field['name']]['title'] = strip_tags($_POST['fields'][$field['name']]['title']);
                    }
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
                    if (isset($field['type']) and is_string($field['type'])) {

                        if ($type_table == "mysql") {
                            $row = FormConfig::getField($field['type']);
                        } else {
                            $row = FormConfig::getFieldMongodb($field['type']);
                        }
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
                    $fields[$field['name']] = array('showsearch' => $showsearch, 'required' => $required, 'showinlist' => $showinlist, 'title' => $field['title'], 'type' => $field['type'], 'options' => array());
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
                                if (!(isset($field['options'][$key]) and is_string($field['options'][$key]) and strlen($field['options'][$key]) > 0)) {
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

                    if ($type_table == "mysql") {
                        FormConfig::addField($form_table, $field['name'], $fields[$field['name']]);
                    }
                }
            }



            $form->fields = json_encode($fields);
        }
        $form->save();
        return true;
    }

    static function add() {




        if (!(isset($_POST['title']) and is_string($_POST['title']) and strlen($_POST['title']) > 0)) {
            \plugcomponents\Notify::add("Вы не ввели заголовок формы", "error");
            return false;
        }

        if (!(isset($_POST['email']) and is_string($_POST['email']) and filter_var($_POST['email'], FILTER_VALIDATE_EMAIL))) {
            \plugcomponents\Notify::add("Вы не ввели email для уведомлений", "error");
            return false;
        }
        $type = "mysql";

        if (class_exists("\\mg\\MongoQuery")) {


            if (isset($_POST['type']) and $_POST['type'] == "mongodb") {
                $type = "mongodb";
            }
        }

        $id = 1;
        $query = Lazer::table('forms')->orderBy("id", "DESC")->findAll();


        if (count($query)) {
            foreach ($query as $q) {
                $id = $q->id + 1;
                break;
            }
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
                if (isset($field['type']) and is_string($field['type'])) {
                    if ($type == "mysql") {
                        $row = FormConfig::getField($field['type']);
                    } else {
                        $row = FormConfig::getFieldMongodb($field['type']);
                    }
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

                $fields[$field['name']] = array('unique' => $unique, 'css_class' => '', 'placeholder' => "", 'showsearch' => $showsearch, 'required' => $required, 'showinlist' => $showinlist, 'title' => $field['title'], 'type' => $field['type'], 'options' => array());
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
                            if (!(isset($field['options'][$key]) and is_string($field['options'][$key]) and strlen($field['options'][$key]) > 0)) {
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


        $newform = \db\JsonQuery::insert("forms");
        $newform->id = $id;
        $newform->fields = json_encode($fields);
        $newform->title = strip_tags($_POST['title']);
        $newform->email = strtolower($_POST['email']);
        $newform->notify = "";
        $newform->type = $type;

        $newform->save();
        if ($type == "mysql") {
            FormConfig::createTable($newform);
        }


        return true;
    }

    static function deleteField($form, $field) {
        if (count($form['fields']) == 1) {
            \plugcomponents\Notify::add("Вы не можете удалить единственное поле!");
            return false;
        }
        unset($form['fields'][$field]);
        $object = \db\JsonQuery::get($form['id'], "forms", "id");
        $object->fields = json_encode($form['fields']);

        if ($form['type'] == "mysql") {
            $sql = 'ALTER TABLE `' . $form['table'] . '` 
DROP COLUMN `' . $field . '`;';
            $connection = \Yii::$app->getDb();
            $command = $connection->createCommand($sql);

            $result = $command->execute();
        }
        $object->save();
    }

    static function createTable($form) {

        $fields = json_decode($form->fields, true);

        $additional_sql = "";
        foreach ($fields as $key => $field) {
            $class = "\\content\\fields\\" . $field['type'];
            $obj = new $class($key, $key);
            $additional_sql .= $obj->_raw_create_sql() . ",";
        }

        $sql = 'CREATE TABLE `forms' . $form->id . '` (
  `last_id` INT NOT NULL AUTO_INCREMENT,
  ' . $additional_sql . '
  `date_create` DATE NULL,
  PRIMARY KEY (`last_id`));';

        $connection = \Yii::$app->getDb();
        $command = $connection->createCommand($sql);

        $result = $command->execute();
    }

    static function isExist($id) {
        $table = \db\JsonQuery::get($id, "forms", "id");
        if (is_object($table)) {
            return true;
        }
        return false;
    }

    static function load($last_id, $uid, $row) {
        
    }

    static function get($id) {
        $row = \db\JsonQuery::get((int) $id, "forms", "id");
        if (!is_object($row)) {
            return null;
        } else {
            $row = array('type' => $row->type, 'notify' => $row->notify, 'id' => $row->id, 'email' => $row->email, 'title' => $row->title, 'fields' => $row->fields);
            $row['table'] = "forms" . $row['id'];

            $row['fields'] = json_decode($row['fields'], true);



            foreach ($row['fields'] as $key => $field) {
                if ($row['type'] == "mysql") {
                    $tmp = FormConfig::getField($field['type']);
                } else {
                    $tmp = FormConfig::getFieldMongodb($field['type']);
                }
                $placeholder = "";
                if (isset($field['placeholder'])) {
                    $placeholder = $field['placeholder'];
                }
                $css_class = "";
                if (isset($field['css_class'])) {
                    $css_class = $field['css_class'];
                }
                $row['fields'][$key]['required'] = $field['required'];
                $row['fields'][$key]['type_name'] = $tmp['title'];
                $row['fields'][$key]['type'] = $field['type'];
                $row['fields'][$key]['name'] = $key;
                $row['fields'][$key]['placeholder'] = $placeholder;
                $row['fields'][$key]['css_class'] = $css_class;
                $row['fields'][$key]['options'] = $field['options'];
                $row['fields'][$key]['config'] = $tmp['config'];
            }
        }
        return $row;
    }

    static function getField($name) {
        $return = null;
        $result = TableConfig::fields();
        if (count($result)) {
            foreach ($result as $row) {
                if ($row['name'] == $name) {
                    $class = "\\content\\fields\\" . $name;
                    $obj = new $class("test", "test");
                    $tmp = $obj->getConfigOptions();
                    $array = array();
                    $array = $row;
                    $array['name'] = $row['name'];
                    $array['config'] = $tmp;
                    $return = $array;
                    break;
                }
            }
        }
        return $return;
    }

    static function getFieldMongodb($name) {
        $return = null;
        $result = \mg\core\CollectionModel::fields();
        if (count($result)) {
            foreach ($result as $row) {
                if ($row['name'] == $name) {
                    $class = "\\mg\\fields\\" . $name;
                    $obj = new $class("test", "test");
                    $tmp = $obj->getConfigOptions();
                    $array = array();
                    $array = $row;
                    $array['name'] = $row['name'];
                    $array['config'] = $tmp;
                    $return = $array;
                    break;
                }
            }
        }
        return $return;
    }

}
