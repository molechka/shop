<?php

namespace content\fields;

use content\models\SqlModel;
use content\models\AbstractField;
use yii\db\Query;

class Multiselect extends AbstractField {

    protected $type_run = "on_end";

    public function set() {
        $results = array();

        $values = $this->value;

        $condition = array('and');
        $condition[] = array('from_table' => $this->table);
        $condition[] = array("data_table" => $this->option('table'));
        $condition[] = array("row_id" => $this->option['row']["last_id"]);



        if (isset($values) and is_array($values) and count($values)) {
            \db\SqlQuery::delete("multiselect", $condition);
            foreach ($values as $val) {
                $result = $this->isExist($val);

                if ($result) {

                    $new_array = array();
                    $new_array['from_table'] = $this->table;
                    $new_array['data_table'] = $this->option('table');
                    $new_array['row_id'] = $this->option['row']["last_id"];
                    $new_array['value'] = $val;

                    $new_array['last_id'] = \db\SqlQuery::insert($new_array, "multiselect");
                }
            }
        }

        if (count($results)) {
            return count($results);
        } else {
            return 0;
        }
    }

    private function isExist($value) {



        if (is_numeric($value)) {
            $query = new Query;


            $result = $query->select("*")->from($this->option('table'))->where(array($this->option('pk') => (int) $value))->one();

            if (is_array($result)) {
                return true;
            } else {
                return false;
            }
        }
    }

    public function getConfigOptions() {

        return array('table' => array('type' => 'text', 'title' => 'Имя таблицы'), 'pk' => array('type' => 'text', 'title' => 'Primary Key'), 'title' => array('type' => 'text', 'title' => 'Название поля заголовка'));
    }

    public function parse($rows) {
        $nametable = $this->table;
        $condition = array('and');
        $condition[] = array('from_table' => $this->table);
        $condition[] = array("data_table" => $this->option('table'));

        $images = new Query();
        $images->select("*")->from("multiselect")->where($condition);

        $ids = array();

        $result_images = array();

        if (count($rows) > 0) {


            $tmp_res = $images->all();

            if (count($tmp_res)) {

                $condition_ids = array();
                $condition_titles = array('or');
                foreach ($tmp_res as $key => $res) {
                    if (!isset($condition_ids['id_' . $res['value']])) {
                        $condition_titles[] = array($this->option('pk') => $res['value']);
                        $condition['id_' . $res['value']] = 1;
                    }
                }
                if (count($condition_titles) > 0) {
                    $query = new Query();
                    $query->select("*")->from($this->option("table"))->where($condition_titles);
                    $tmp_rows = $query->all();
                    if (count($tmp_rows)) {
                        foreach ($tmp_rows as $row) {
                            foreach ($tmp_res as $key => $res) {

                                if ((string) $res['value'] == (string) $row[$this->option('pk')]) {
                                    $result = array();
                                    $result['value'] = $row[$this->option('pk')];
                                    $result['title'] = $row[$this->option('title')];
                                    $tmp_res[$key]['result'] = $result;
                                }
                            }
                        }
                    }
                }



                foreach ($tmp_res as $res) {
                    if (isset($res['result'])) {
                        if (!isset($result_images['id_' . $res['row_id']])) {
                            $result_images['id_' . $res['row_id']] = array();
                        }
                        $result_images['id_' . $res['row_id']][] = $res['result'];
                    }
                }
                $condition = array('or');



                foreach ($rows as $k => $row) {

                    if (isset($result_images['id_' . $row['last_id']])) {

                        $row[$this->name] = $result_images['id_' . $row['last_id']];
                        $row[$this->name . "_val"] = $result_images['id_' . $row['last_id']];
                    }
                    $rows[$k] = $row;
                }
            }
        }
        return $rows;
    }

    public function renderValue() {
        $value = $this->value;
        $result = "";

        if (is_array($value) and count($value)) {
            foreach ($value as $val) {


                $result .= $val['title'] . ",";
            }
        }
        return $result;
    }

    public function _raw_create_sql() {
        $result = '`' . $this->name . '` INT NULL';
        return $result;
    }

    private function getData() {
        $result = array();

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
        $query = new Query();

        $values = array();
        if (isset($this->option['row']["last_id"])) {
            $condition = array('and');
            $condition[] = array('from_table' => $this->table);
            $condition[] = array("data_table" => $this->option('table'));
            $condition[] = array("row_id" => $this->option['row']["last_id"]);
            $query->select("*")->from("multiselect")->where($condition);
            $all = $query->all();

            if (count($all)) {
                foreach ($all as $row) {
                    $values['id_' . $row['value']] = 1;
                }
            }
        }
        $this->option['values'] = $values;




        return $this->render();
    }

    public function getFieldTitle() {

        return 'Multiselect';
    }

}
