<?php

namespace forms\models;

use Yii;
use yii\db\Query;
use content\models\TableConfig;
use Lazer\Classes\Database as Lazer;

class FormModel {

//    static function messageArr($name,$array,$message,$isfirst=true) {
//        $original="{%" . $name . "%}";
//        foreach($array as $key=>$val){
//            if(!is_array($val)){
//            $tmp_row="{%" . $name . ".".$key."%}";
//            if($isfirst){
//            $tmp_row="{%" . $name . ".[n].".$key."%}";    
//            }
//            $message=str_replace($tmp_row)
//            }else if(isset($val) and is_array($val) and count($val)){
//            $message= FormModel::messageArr($name, $val, $message,false);    
//            }
//        }
//        return $message;
//    }

    static function send($form) {
        $array = array();
        $after_insert = array();
        foreach ($form['fields'] as $name => $field) {
            $value = "";
            if (($field['required'] == 1 and ( !isset($_POST[$name]) and ! isset($_FILES[$name]) ))) {
                \plugcomponents\Notify::add("Вы не заполнили поле " . $field['title'], $name);
                return false;
            }

            if ($form['type'] == "mysql") {
                $class = "\\content\\fields\\" . $field['type'];
            } else {
                $class = "\\mg\\fields\\" . $field['type'];
            }
            $obj = new $class("", $field['name'], $field['options'], (bool) $field['required'], $field['title']);
            if ($obj->isRunonEnd()) {
                $after_insert[$name] = $field;
            } else {
                if (isset($_POST[$name]) or isset($_FILES[$name])) {

                    if (!isset($_POST[$name])) {
                        $_POST[$name] = $_FILES[$name];
                    }

                    $obj = new $class($_POST[$name], $field['name'], $field['options'], (bool) $field['required'], $field['title']);


                    if ($form['type'] == "mysql") {
                        $value = $obj->set();
                    } else {
                        $value = $obj->set();
                    }


                    if (is_null($value) and (bool) $field['required'] === true) {

                        \plugcomponents\Notify::add("Вы не заполнили поле " . $field['title'], $field['name']);
                        return false;
                    } else {
                        if (is_null($value)) {
                            $value = "";
                        }
                    }
                }
            }
            $array[$name] = $value;
            $form['fields'][$name]['obj'] = $obj;
        }
        $array['date_create'] = date('Y-m-d');
        if ($form['type'] == "mysql") {
            $last_id = \db\SqlQuery::insert($array, $form['table']);
            $model = new DynamicForm($form['id']);
            $row = $model->one($last_id);
        } else {
            $result = \mg\MongoQuery::insert($array, $form['table']);
            $last_id = $result['last_id'];
            $model = new \mg\core\DynamicForm($form['id']);
            $row = $model->one($last_id);
        }
        if (count($after_insert)) {


            if ($form['type'] == "mysql") {
                foreach ($after_insert as $name => $field) {
                    $class = $class = "\\content\\fields\\" . $field['type'];
                    $tablename = "forms" . (string) $form['id'];

                    $option = $field['options'];
                    $option['row'] = $row;
                    $name = $field['name'];
                    $value = "";
                    $field_obj = new $class($value, $name, $option, false, "", "", $tablename);
                    $field_obj->_set();
                }
            }
        }



        $message = $form['notify'];
        $new_row = array($row);
        foreach ($form['fields'] as $name => $val) {
            $new_row = $val['obj']->parse($new_row);
        }
        $row = $new_row[0];

        foreach ($form['fields'] as $name => $val) {


            $prefix = "_val";
            if ($form['type'] == "mongodb") {
                $prefix = "";
            }


            if (!is_array($row[$name . $prefix])) {
                $message = str_replace("{%" . $name . "%}", $row[$name . $prefix], $message);
            } else if (isset($row[$name . $prefix]) and is_array($row[$name . $prefix]) and count($row[$name . $prefix])) {
                
            }
        }
        if (is_array($row) and count($row)) {
            foreach ($row as $key => $field) {
                if (!is_array($field)) {
                    $message = str_replace("{%" . $key . "%}", $row[$key], $message);
                }
            }
        }


        \plugsystem\models\EventModel::run((string) $form['id'] . "_form_before_send", array('form' => $form, 'row' => $row));
        \plugsystem\models\EventModel::run("form_before_send", array('form' => $form, 'row' => $row));

        $form_result = \plugsystem\GlobalParams::get("form_result");

        if (isset($form_result) and is_array($form_result) and isset($form_result['type']) and $form_result['type'] == "error") {

            if ($form['type'] == "mysql") {

                \db\SqlQuery::delete("forms" . $form['id'], array('last_id' => $row['last_id']));
            } else {

                \mg\MongoQuery::delete("forms" . $form['id'], array('last_id' => (int) $row['last_id']));
            }

            \plugcomponents\Notify::add($form_result['message'], $form_result['errfield']);
            return false;
        }
        \mailer\models\Tomail::send($form['email'], "Новое сообщение из " . $form['title'], $message);
        \plugsystem\models\EventModel::run((string) $form['id'] . "_form_after_send", array('form' => $form, 'row' => $row));

        return true;
    }

    static function loadBlock($id, $postfix) {
        $form = FormConfig::get($id);
        if (!is_array($form)) {
            return "";
        }
        $params = \plugsystem\GlobalParams::params();
        $data = array();
        $data['form'] = $form;
        $data['url'] = $params['current_url'];
        $file_path = "plugin/forms/form" . $form['id'] . ".php";


        if (file_exists(\plugsystem\GlobalParams::getDocumentRoot() . "/themefrontend/plugin/forms/form" . $form['id'] . $postfix . ".php")) {
            $file_path = "plugin/forms/form" . $form['id'] . $postfix . ".php";
        }

        $html = \plugsystem\GlobalParams::render($file_path, $data, true);

        foreach ($form['fields'] as $field_name => $field) {
            $nametable = "forms" . $form['id'];
            if (!isset($field['placeholder'])) {
                $field['placeholder'] = "";
            }
            if (!isset($field['css_class'])) {
                $field['css_class'] = "";
            }
            if ($form['type'] == "mysql") {
                $class = "\\content\\fields\\" . $field['type'];
            } else {
                $class = "\\mg\\fields\\" . $field['type'];
            }

            $obj = new $class("", $field['name'], $field['options'], (bool) $field['required'], $field['placeholder'], $field['css_class'], $nametable);
            $field_html = $obj->get();
            $html = str_replace("{%" . $field['name'] . "_input%}", $field_html, $html);
        }
        return $html;
    }

    static function load($array, $uid, $from_array) {

        $form = FormConfig::get($array['id']);
        if (!is_array($form)) {
            return "";
        }
        $params = \plugsystem\GlobalParams::params();
        $data = array();
        $data['form'] = $form;
        $data['url'] = $params['current_url'];
        $file_path = "plugin/forms/form" . $form['id'] . ".php";


        if (file_exists(\plugsystem\GlobalParams::getDocumentRoot() . "/themefrontend/plugin/forms/" . $from_array['prefix'] . "form" . $form['id'] . ".php")) {
            $file_path = "plugin/forms/" . $from_array['prefix'] . "form" . $form['id'] . ".php";
        } else if (file_exists(\plugsystem\GlobalParams::getDocumentRoot() . "/themefrontend/plugin/forms/" . $from_array['prefix'] . $from_array['last_id'] . "_form" . $form['id'] . ".php")) {
            $file_path = "plugin/forms/" . $from_array['prefix'] . $from_array['last_id'] . "_form" . $form['id'] . ".php";
        }

        $html = \plugsystem\GlobalParams::render($file_path, $data, true);

        foreach ($form['fields'] as $field_name => $field) {
            $nametable = "forms" . $form['id'];
            if (!isset($field['placeholder'])) {
                $field['placeholder'] = "";
            }
            if (!isset($field['css_class'])) {
                $field['css_class'] = "";
            }
            if ($form['type'] == "mysql") {
                $class = "\\content\\fields\\" . $field['type'];
            } else {
                $class = "\\mg\\fields\\" . $field['type'];
            }

            $obj = new $class("", $field['name'], $field['options'], (bool) $field['required'], $field['placeholder'], $field['css_class'], $nametable);
            $field_html = $obj->get();
            $html = str_replace("{%" . $field['name'] . "_input%}", $field_html, $html);
        }
        return $html;
    }

}
