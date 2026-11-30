<?php

namespace mg;

use plugsystem\models\EventModel;
use yii\mongodb\Query;
use yii;

class MongoQuery {

    public static function delete($collection, $criteria) {
        if (isset($collection) and is_array($criteria)) {
            $namecollection = $collection;
            $collection = Yii::$app->mongodb->getCollection($collection);
            $options = array();



            EventModel::run($namecollection . "_delete", array('collection' => $namecollection, 'condition' => $criteria));
            $result = $collection->remove($criteria);

            return $result;
        }
    }

    public static function insert($array, $namecollection) {

        $collection = Yii::$app->mongodb->getCollection($namecollection);

        if (!isset($array['last_id'])) {

            $array['last_id'] = MongoQuery::getLastid($namecollection);

            $array['order_last_id'] = $array['last_id'];
        }

        $collection->insert($array);

        EventModel::run($namecollection . "_insert", array('array' => $array));
        EventModel::run("insert", array('collection' => $namecollection, 'array' => $array));

        return $array;
    }

    public static function count($collection, $condition) {
        $query = new Query();
        // compose the query
        return $query->select(['*'])->from($collection)->where($condition)->count();
    }

    public static function get($collection, $condition, $sort = array('_id' => -1)) {
        if (is_numeric($condition)) {
            $last_id = (int) $condition;
            $condition = array('last_id' => $last_id);
        }
        return MongoQuery::execute_one($collection, $condition, $sort, 10, 0);
    }

    public static function execute($collection, $condition = array(), $sort = array('_id' => -1), $limit = 25, $offset = 0) {
        $criteria = $condition;

        $query = new Query;

        $query->from($collection)->where($condition)->offset($offset)->limit($limit);
        if (count($sort)) {
            foreach ($sort as $skey => $s) {
                if ($s == -1) {
                    $s = SORT_DESC;
                } else {
                    $s = SORT_ASC;
                }
                $sort[$skey] = $s;
            }
        }
        $query->orderBy($sort);
        $models = $query->all();
        if ($collection != "object") {
            $models = \languages\models\LanguageParse::start_list($models);
        }
        return $models;
    }

    public static function execute_one($collection, $condition = array(), $sort = array('_id' => -1), $limit = 25, $offset = 0) {
        $criteria = $condition;

        $query = new Query;

        $query->from($collection)->where($condition);
        if (count($sort)) {
            foreach ($sort as $skey => $s) {
                if ($s == -1) {
                    $s = SORT_DESC;
                } else {
                    $s = SORT_ASC;
                }
                $sort[$skey] = $s;
            }
        }
        $query->orderBy($sort);
        $models = $query->one();
        if (isset($models) and is_array($models) and $collection != "object") {
            $models = \languages\models\LanguageParse::start_list($models);
        }
        return $models;
    }

    public static function all($collection, $condition = array(), $sort = array('_id' => -1)) {
        return MongoQuery::execute2($collection, $condition, $sort);
    }

    public static function execute2($collection, $condition = array(), $sort = array('_id' => -1)) {
        $criteria = $condition;

        $query = new Query;

        $query->from($collection)->where($condition);
        if (count($sort)) {
            foreach ($sort as $skey => $s) {
                if ($s == -1) {
                    $s = SORT_DESC;
                } else {
                    $s = SORT_ASC;
                }
                $sort[$skey] = $s;
            }
        }
        $query->orderBy($sort);
        $models = $query->all();
        if ($collection != "object") {
            $models = \languages\models\LanguageParse::start_list($models);
        }
        return $models;
    }

    public static function update($array, $collection, $condition, $multiple = false, $modifier = '$set') {
        if (isset($array) and isset($collection) and isset($condition)) {


            // $collection=new EDMSQuery($collection);
            $namecollection = $collection;
            $collection = Yii::$app->mongodb->getCollection($collection);
            $action = is_array($modifier) ? $modifier : array($modifier => $array);
            $options = array();
            if ($multiple == true) {
                $options['multiple'] = true;
            }

            if ($modifier == '$setOnInsert') {
                $options['upsert'] = true;
            }

            $old_data = null;
            if ($namecollection == "goats") {
                $res = MongoQuery::all("goats", $condition);

                if (count($res) == 1) {
                    $old_data = $res[0];
                }
            }

            $result = $collection->update($condition, $action, $options);
            if (!is_null($old_data)) {
                EventModel::run($namecollection . "_update2", array('old' => $old_data, 'condition' => $condition, 'multiple' => $multiple, 'modifier' => '$set'));
            }
            EventModel::run($namecollection . "_update", array('array' => $array, 'condition' => $condition, 'multiple' => $multiple, 'modifier' => '$set'));

            return $result;
        }
    }

    public static function getLastId($name_collection) {

        if ($name_collection == "cms_users") {
            $last_id = rand(111111, 999999);
            $count = MongoQuery::count($name_collection, array('last_id' => $last_id));
            while ($count > 0) {
                $last_id = rand(111111, 999999);
                $count = MongoQuery::count($name_collection, array('last_id' => $last_id));
            }
            return $last_id;
        } else {
            $name = "userid";
            $collection = Yii::$app->mongodb->getCollection("noicms_counters");
            $retval = $collection->findAndModify(
                    array('last_id' => $name_collection . "_" . $name), array('$inc' => array("seq" => 1)), array(
                "new" => true,
                    )
            );

            if ($retval === null or ( isset($retval) and ! isset($retval['seq']))) {

                $result = MongoQuery::execute($name_collection, array(), array('_id' => -1), 1);

                if (isset($result[0]['last_id'])) {
                    $array_insert = array();
                    $array_insert['last_id'] = $name_collection . "_" . $name;
                    $array_insert['seq'] = $result[0]['last_id'];
                } else {
                    $array_insert = array();
                    $array_insert['last_id'] = $name_collection . "_" . $name;
                    $array_insert['seq'] = 1;
                }
                MongoQuery::insert($array_insert, "noicms_counters");
                return MongoQuery::getLastId($name_collection);
            } else {

                if (isset($retval['seq'])) {
                    return $retval['seq'];
                } else {
                    return 1;
                }
            }
        }
    }

}
