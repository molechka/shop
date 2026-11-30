<?php

namespace content\models;

use plugsystem\GlobalParams;

abstract class AbstractField {

    protected $value = null;
    protected $option = null;
    protected $name = null;
    /*
      on_begin означает что запуск поля будет в начале
      on_end  означает что запуск поля будет только в конце после операции вставки или обновления
     */
    protected $type_run = "on_begin";
    protected $isvisible = true;
    protected $required = false;
    protected $placeholder = "";
    protected $css_class = "";
    protected $table = null;

    public function __construct($value, $name, $option = array(), $required = false, $placeholder = "", $css_class = "", $table = "") {
        $this->option = $option;
        $this->name = $name;
        $this->value = $value;
        $this->required = $required;
        $this->placeholder = $placeholder;
        $this->css_class = $css_class;

        $this->table = $table;
    }

    public function getConfigOptions() {

        return array();
    }

    public function isHidden() {
        if ($this->isvisible == true) {
            return false;
        } else {
            return true;
        }
    }

    public function isRunonEnd() {
        if ($this->type_run == "on_begin") {
            return false;
        } else {
            return true;
        }
    }

    public function renderValue() {
        return $this->value;
    }

    public function getVal() {
        $this->value = null;

        if (isset($_POST[$this->name])) {
            $this->value = $_POST[$this->name];
        }

        if (isset($_FILES[$this->name]) and ! empty($_FILES[$this->name])) {
            $this->value = $_FILES[$this->name];
        }
    }

    public function parse($results) {
        return $results;
    }

    public function upload($type) {
        /*         * * check if a file was uploaded ** */


        if (isset($this->value) and strlen($this->value['tmp_name']) > 0) {
            if (is_uploaded_file($this->value['tmp_name'])) {
                if ($type == "image" and getimagesize($this->value['tmp_name']) == false) {
                    return null;
                }

                /*                 * *  get the image info. ** */




                /*                 * *  check the file is less than the maximum file size ** */



                $ext = pathinfo($this->value['name'], PATHINFO_EXTENSION);
                $file_name = md5(date('YmdHis' . rand(0, 9999))) . "." . $ext;
                $web = "/files/tmpfiles/" . $file_name;
                $path = $_SERVER['DOCUMENT_ROOT'] . $web;


                if (move_uploaded_file($this->value['tmp_name'], $path)) {
                    return $web;
                } else {
                    return null;
                }

                return $this->web_path . '' . $file_name;
            } else {
                
            }
        } else {
            return null;
        }
    }

    public function _set($value = null) {
        if (!is_null($value)) {
            $this->value = $value;
        }
        if (isset($_POST[$this->name])) {
            $this->value = $_POST[$this->name];
        }

        if (isset($_FILES[$this->name]) and ! empty($_FILES[$this->name])) {
            $this->value = $_FILES[$this->name];
        }
        return $this->set();
    }

    public function setOtherField($value, $field) {
        $sql_params = GlobalParams::get("sql_params");
        if (!is_array($sql_params)) {
            $sql_params = array();
        }
        $sql_params[$field] = $value;
        GlobalParams::set("sql_params", $sql_params);
    }

    public function parse_query_list($query, $table) {
        $query->addSelect(array($table . "." . $this->name . " as " . $this->name . "_val"));
        return $query;
    }

    abstract public function _raw_create_sql();

    abstract public function set();

    abstract public function get();

    abstract public function getFieldTitle();

    protected function option($key) {
        if (isset($this->option[$key])) {
            return $this->option[$key];
        } else {
            return null;
        }
    }

    protected function render() {
        $nameclass = get_class($this);
        $explode = explode('\\', $nameclass);
        $class = $explode[count($explode) - 1];
        $class = strtolower($class);
        $data = array();
        $data['value'] = $this->value;

        $data['option'] = $this->option;
        if (count($data['option']) > 0) {
            foreach ($data['option'] as $key => $val) {
                $data[$key] = $val;
            }
        }
        $data['name'] = $this->name;
        $data['required'] = $this->required;
        $data['placeholder'] = $this->placeholder;
        $data['css_class'] = $this->css_class;


        return GlobalParams::render("/fields/" . $class, $data);
    }

}
