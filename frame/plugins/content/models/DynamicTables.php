<?php

namespace content\models;

use Yii;
use yii\db\Query;

class DynamicTables {

    private $table = null;
    private $limit = null;
    private $offset = null;
    private $condition = null;

    function __construct($nametable) {
        $this->table = \db\JsonQuery::get($nametable, "tables", "name");
    }

    static function getConfig() {
        \setup\models\SampleModel::check();
    }

    public function condition($condition) {
        if (is_array($condition)) {
            $this->condition = $condition;
        }
    }

    private function parse_query_list($query) {

        $fields = json_decode($this->table->fields, true);
        $results = array();
        foreach ($fields as $name => $field) {
            $fieldclass = '\\content\\fields\\' . ucfirst($field['type']);
            $obj = new $fieldclass($name, $name, $field['options']);
            $query = $obj->parse_query_list($query, $this->table->name);
        }
        return $query;
    }

    public function all() {
        $result_rows = array();
        $query = new Query;
        // compose the query
        $query->select(array($this->table->name . ".*"));

        $query->from($this->table->name);
        if (isset($this->condition) and is_array($this->condition)) {

            $query->where($this->condition);
        }
        $query = $this->parse_query_list($query);
        $count = $query->count();


        if (!is_null($this->limit)) {
            $query->limit($this->limit);
        }
        if (!is_null($this->offset)) {
            $query->offset($this->offset);
        }
        $query->orderBy($this->getOrderby());


// build and execute the query

        $rows = $query->all();

        $rows = RowModel::run_parse($rows, $this->table->name);

        $result = array();
        $result['rows'] = $rows;
        $result['count'] = $count;
        $result['current'] = 0;
        if (!is_null($this->limit) and ! is_null($this->offset)) {
            $result['current'] = $this->limit + $this->offset;
        }

        return $result;
    }

    public function getFieldsinList() {
        $result = array();
        $fields = json_decode($this->table->fields, true);
        foreach ($fields as $key => $field) {
            $name = $key;
            if ((int) $field['showinlist'] == 1) {
                $options = array();
                if (isset($field['options'])) {
                    $options = $field['options'];
                }

                $class = "\\content\\fields\\" . $field['type'];
                $obj = new $class("", $key, $options, $required = false, $placeholder = "", $css_class = "", $this->table->name);
                $result[] = array('obj' => $obj, 'name' => $key, 'title' => $field['title']);
            }
        }
        return $result;
    }

    private function getOrderby() {
        $table = $this->table;
        $field = $table->sort_field;
        if ($table->sort_field == "arrow_sort") {
            $field = $table->name . ".sort";
        }

        $table = $this->table;
        $result = array($field => SORT_ASC);
        if ($table->sort_type == "DESC") {
            $result[$field] = SORT_DESC;
        }

        return $result;
    }

    public function offset($number) {
        if (is_numeric($number)) {
            $this->offset = (int) $number;
        }
    }

    public function limit($number) {
        if (is_numeric($number)) {
            $this->limit = (int) $number;
        }
    }

    public function getTable() {
        return $this->table;
    }

}
