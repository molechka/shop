<?php

namespace db;

use Lazer\Classes\Database as Lazer;
use yii\base\ExitException;
use yii\base\ErrorException;
use Exception;

class JsonQuery {

    static function init() {
        //Lazer::remove('tables');
        try {
            try {
                \Lazer\Classes\Helpers\Validate::table('tables')->exists();
            } catch (Exception $ex) {
                $result = Lazer::create('tables', array(
                            'name' => 'string',
                            'title' => 'string',
                            'fields' => 'string',
                            'count' => 'integer'
                ));
                //Database doesn't exist
            }

            try {
                \Lazer\Classes\Helpers\Validate::table('collections')->exists();
            } catch (Exception $ex) {

                $result = Lazer::create('collections', array(
                            'name' => 'string',
                            'title' => 'string',
                            'fields' => 'string',
                            'count' => 'integer'
                ));
                //Database doesn't exist
            }

            try {
                \Lazer\Classes\Helpers\Validate::table('forms')->exists();
            } catch (Exception $ex) {
                $result = Lazer::create('forms', array(
                            'id' => 'integer',
                            'title' => 'string',
                            'email' => 'string',
                            'fields' => 'string'
                ));
                //Database doesn't exist
            }
            try {
                \Lazer\Classes\Helpers\Validate::table('routes')->exists();
            } catch (Exception $ex) {
                $result = Lazer::create('routes', array(
                            'id' => 'integer',
                            'old_url' => 'string',
                            'new_url' => 'string',
                            'title' => 'string',
                            'meta_keywords' => 'string',
                            'meta_description' => 'string'
                ));
                //Database doesn't exist
            }
            try {
                \Lazer\Classes\Helpers\Validate::table('setup')->exists();
            } catch (Exception $ex) {
                $result = Lazer::create('setup', array(
                            'id' => 'integer',
                            'title' => 'string',
                            'html' => 'string',
                            'meta_keywords' => 'string',
                            'meta_description' => 'string'
                ));
                //Database doesn't exist
            }

            try {
                \Lazer\Classes\Helpers\Validate::table('menus')->exists();
            } catch (Exception $ex) {
                $result = Lazer::create('menus', array(
                            'id' => 'integer',
                            'title' => 'string',
                            'links' => 'string',
                            'status' => 'integer',
                ));
                //Database doesn't exist
            }
            try {
                \Lazer\Classes\Helpers\Validate::table('blocks')->exists();
            } catch (Exception $ex) {
                $result = Lazer::create('blocks', array(
                            'id' => 'integer',
                            'title' => 'string',
                            'html' => 'string',
                            'type' => 'string',
                            'type_arr' => 'string',
                            'params' => 'string',
                            'status' => 'integer',
                ));
                //Database doesn't exist
            }


//            try {
//                \Lazer\Classes\Helpers\Validate::table('reps')->exists();
//            } catch (Exception $ex) {
//                $result = Lazer::create('reps', array(
//                            'id' => 'integer',
//                            'name' => 'string',
//                            'branch' => 'string',
//                            'sync' => 'string',
//                            'favc' => 'string'
//                ));
//                //Database doesn't exist
//            }
//            try {
//                \Lazer\Classes\Helpers\Validate::table('ftps')->exists();
//            } catch (Exception $ex) {
//                $result = Lazer::create('ftps', array(
//                            'id' => 'integer',
//                            'name' => 'string',
//                            'ip' => 'string',
//                            'port' => 'integer',
//                            'type' => 'string',
//                            'login' => 'string',
//                            'password' => 'string',
//                            'path' => 'string'
//                ));
//                //Database doesn't exist
//            }
        } catch (Exception $ex) {
            //Database doesn't exist
        }
    }

    static function delete($id, $field, $table) {
        Lazer::table($table)->where($field, '=', $id)->find()->delete();
    }

    static function get($id, $table, $field = "id") {
        try {
            if (is_null($id)) {
                $row = Lazer::table($table)->find();
            } else {
                $row = Lazer::table($table)->where($field, '=', $id)->find();
            }

            if (isset($row->id)) {
                return $row;
            } else {
                return false;
            }
        } catch (Exception $ex) {
            //Database doesn't exist
            return false;
        }
    }

    static function all($table, $order_field = 'id', $order_type = "ASC") {

        $rows = Lazer::table($table)->orderBy($order_field, $order_type)->findAll();


        return $rows;
    }

    static function insert($table) {
        $row = Lazer::table($table);
        return $row;
    }

    static function save($array, $table, $row = null) {
        if ($row == null) {
            $row = JsonQuery::insert($table);
        }
        foreach ($array as $key => $value) {
            if (is_array($value)) {
                $value = json_encode($value);
            }
            $row->$key = $value;
        }

        $row->save();
        return $row;
    }

}
