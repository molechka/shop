<?php

namespace content\models;

use db\SqlQuery;
use plugsystem\GlobalParams;
use plugsystem\models\NotifyModel;
use yii\db\Connection;
use Yii;
use yii\db\Query;

class ArrowModel {

    public static function up($nametable, $id) {
        $primarykey = "last_id";
        $query = new Query();
        $query->select("*")->from($nametable);
        $query->where(array("=", $primarykey, $id));
        $result = $query->one();

        if (is_array($result)) {
            $query2 = new Query();
            $query2->select("*")->from($nametable);
            $query2->where(array("<", "sort", $result['sort']));
            $query2->orderBy(array('sort' => SORT_DESC));
            $next = $query2->one();

            if (is_array($next)) {
                $update = array();
                $update['sort'] = $result['sort'];
                SqlQuery::update($nametable, $update, $primarykey . "=" . $next[$primarykey]);
                $update2 = array();
                $update2['sort'] = $next['sort'];
                SqlQuery::update($nametable, $update2, $primarykey . "=" . $result[$primarykey]);
            }
        }
    }

    public static function down($nametable, $id) {
        $primarykey = "last_id";
        $query = new Query();
        $query->select("*")->from($nametable);
        $query->where(array("=", $primarykey, $id));
        $result = $query->one();

        if (is_array($result)) {
            $query2 = new Query();
            $query2->select("*")->from($nametable);
            $query2->where(array(">", "sort", $result['sort']));
            $query2->orderBy(array('sort' => SORT_ASC));
            $down = $query2->one();

            if (is_array($down)) {
                $update = array();
                $update['sort'] = $result['sort'];
                SqlQuery::update($nametable, $update, $primarykey . "=" . $down[$primarykey]);
                $update2 = array();
                $update2['sort'] = $down['sort'];
                SqlQuery::update($nametable, $update2, $primarykey . "=" . $result[$primarykey]);
            }
        }
    }

}
