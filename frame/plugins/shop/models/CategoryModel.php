<?php

namespace shop\models;

class CategoryModel {

    static function getAll() {

        $query = new \yii\db\Query();
        $query->select(array("*"))->from("categorys");
        $query->where(array("enable" => 1));
        $query->orderBy(array("sort" => 1));

        return $query->all();
    }

}
