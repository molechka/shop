<?php

namespace shop\models;

class ColorModel {

    static function getAll() {
        $query = new \yii\db\Query();
        $query->select(array("*"))->from("colors");
        $query->where(array("enable" => 1));
        $query->orderBy(array("sort" => 1));

        return $query->all();
    }

}
