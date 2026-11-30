<?php

namespace db;

use Yii;

class SqlQuery {

    public static function insert($array, $name_table) {
        Yii::$app->db->createCommand()->insert($name_table, $array)->execute();
        $last_id = Yii::$app->db->getLastInsertID();
//        if ($name_table=="name_of_table" ) {
//            $update=array('sort_video'=>$last_id);
//            $primarykey=SqlModel::getPrimaryKey($name_table);
//            SqlQuery::update($name_table, $update, $primarykey."=".$last_id);
//        }
        return $last_id;
    }

    static function count($condition, $nametable) {
        $query = new \yii\db\Query;
        $query->from($nametable)->where($condition);
        return $query->count();
    }

    static function get($condition, $nametable) {
        $query = new \yii\db\Query;
        $query->select("*")->from($nametable)->where($condition);
        return $query->one();
    }

    public static function update($nametable, $update, $condition) {
        Yii::$app->db->createCommand()->update($nametable, $update, $condition)->execute();
    }

    public static function delete($name_table, $condition) {
        Yii::$app->db->createCommand()->delete($name_table, $condition)->execute();
    }

}
