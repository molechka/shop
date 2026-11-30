<?php

namespace content\fields;

use content\models\AbstractField;
use content\models\SqlModel;
use yii\db\Query;

class Select extends AbstractField {

    public function set() {
        $value = $this->value;
        if ($this->isExist()) {
            
        } else {
            $value = null;
        }
        return $value;
    }

    public function getFieldTitle() {

        return 'Список';
    }

    public function _raw_create_sql() {
        $result = '`' . $this->name . '` INT NULL';
        return $result;
    }

    public function parse_query_list($query, $table) {
        $rand = rand(10000, 9999999);
        $shortname = "t" . (string) $rand;

        $query->addSelect($shortname . "." . $this->option('title') . " as " . $this->name . "_val");
        $query->innerJoin($this->option("table") . " " . $shortname, $shortname . "." . $this->option('pk') . "=" . $table . "." . $this->name);

        $query->groupBy(array($table . ".last_id"));
        return $query;
    }

    public function getConfigOptions() {

        return array('table' => array('type' => 'text', 'title' => 'Имя таблицы'), 'pk' => array('type' => 'text', 'title' => 'Primary Key'), 'title' => array('type' => 'text', 'title' => 'Название поля заголовка'));
    }

    private function isExist() {
        $value = $this->value;


        if (is_numeric($value)) {
            $query = new Query;
// compose the query

            $result = $query->select("*")->from($this->option('table'))->where(array($this->option('pk') => (int) $value))->all();

            if (is_array($result)) {
                return true;
            } else {
                return false;
            }
        }
    }

    private function getData() {
        $resutl = array();

        $query = new Query();
        $query->select("*")->from($this->option("table"));
        //$query->where(array("enable" => 1));
        $rows = $query->all();
        if (count($rows)) {
            foreach ($rows as $key => $data) {
                $arr = array('value' => $data[$this->option("pk")], 'title' => $data[$this->option("title")]);
                $result[] = $arr;
            }
        }

        $this->option['rows'] = $result;
    }

    public function get() {
        $this->getData();
        return $this->render();
    }

}
