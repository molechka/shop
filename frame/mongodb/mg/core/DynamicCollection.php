<?php

namespace mg\core;

use Yii;
use yii\db\Query;

class DynamicCollection {

    private $collection = null;
    private $limit = null;
    private $offset = null;
    private $condition = null;
    private $lang = null;

    function __construct($nametable, $lang = "null") {
        if (\languages\models\LanguageHelp::is()) {
            $languages = \languages\models\LanguageHelp::getAll();
            if (in_array($lang, $languages)) {
                $this->lang = $lang;
            }
        }
        $this->collection = \db\JsonQuery::get($nametable, "collections", "name");
    }

    public function condition($condition) {
        if (is_array($condition)) {
            $this->condition = $condition;
        }
    }

    public function all() {
        $result_rows = array();
        $query = new Query;
        $condition = array();


        if (isset($this->condition) and is_array($this->condition)) {

            $condition = $this->condition;
        }

        $count = \mg\MongoQuery::count($this->collection->name, $condition);

        $limit = null;
        if (!is_null($this->limit)) {
            $limit = $this->limit;
        }
        $offset = 0;
        if (!is_null($this->offset)) {
            $offset = $this->offset;
        }
        $sort = $this->getOrderby();
        if (is_null($limit)) {
            $rows = \mg\MongoQuery::all($this->collection->name, $condition, $sort);
        } else {
            $rows = \mg\MongoQuery::execute($this->collection->name, $condition, $sort, $limit, $offset);
        }

// build and execute the query





        $result = array();
        $result['rows'] = $rows;
        $result['rows'] = $this->parse($rows);
        $result['count'] = $count;
        $result['current'] = 0;
        if (!is_null($this->limit) and ! is_null($this->offset)) {
            $result['current'] = $this->limit + $this->offset;
        }

        return $result;
    }

    public function parse($rows) {


        $fields = RowModel::getArrayRows($this->collection->name);
        if (count($rows)) {
            foreach ($rows as $mainkey => $row) {
                if (count($fields)) {
                    foreach ($fields as $key => $field) {
                        $value = null;
                        if (isset($row[$key])) {
                            $value = $row[$key];
                        }
                        if (!is_null($this->lang)) {
                            if (isset($row[$key . "_" . $this->lang])) {
                                $value = $row[$key . "_" . $this->lang];
                            }
                        }
                        $obj = new $field['class']($value, $key, $field['options']);
                        $row[$key] = $obj->display();
                    }
                }
                $rows[$mainkey] = $row;
            }
        }

        return $rows;
    }

    public function getFieldsinList() {
        $result = array();
        $fields = json_decode($this->collection->fields, true);
        foreach ($fields as $key => $field) {
            if ((int) $field['showinlist'] == 1) {
                $result[] = array('name' => $key, 'title' => $field['title']);
            }
        }
        return $result;
    }

    private function getOrderby() {
        $table = $this->collection;
        $field = $table->sort_field;
        if ($table->sort_field == "arrow_sort") {
            $field = $table->name . ".sort";
        }

        $table = $this->collection;
        $result = array($field => 1);
        if ($table->sort_type == "DESC") {
            $result[$field] = -1;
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

    public function getCollection() {
        return $this->collection;
    }

}
