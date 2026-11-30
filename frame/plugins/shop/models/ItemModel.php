<?php

namespace shop\models;

class ItemModel {

    static function get($last_id, $onlyenable = true, $replace_image = true) {
        $query = new \yii\db\Query();
        $query->select(array("items.*", "categorys.title as category_title"))->from("items");
        $query->innerJoin('categorys', 'categorys.last_id = items.category');
        $query->groupBy(array("items.last_id"));
        if ($onlyenable) {
            $query->where(array("and", array("items.enable" => 1), array("items.last_id" => (int) $last_id)));
        } else {
            $query->where(array("items.last_id" => $last_id));
        }
        $item = $query->one();
        if (isset($item) and is_array($item)) {
            if ($replace_image == true) {
                if (!(isset($item['image']) and is_string($item['image']) and strlen($item['image']) > 0)) {
                    $item['image'] = 'https://via.placeholder.com/300x300';
                }
            }
            $item['colors'] = ItemModel::getValues("colors", $item['last_id']);
            $item['sizes'] = ItemModel::getValues("sizes", $item['last_id']);
            $query = new \yii\db\Query();
            $query->select("*")->from("elfinder_files");
            $query->orderBy(array("id_file" => SORT_ASC));
            $query->where(array("type" => 'items_' . $item['last_id']));
            $item['photos'] = $query->all();
            $params = array();
            if (isset($item['params']) and is_string($item['params']) and strlen($item['params']) > 0) {
                $params = mb_split(",", $item['params']);
            }
            $item['params'] = $params;
            return $item;
        }

        return null;
    }

    static function getValues($table, $last_id) {
        $query = new \yii\db\Query();
        $query->select($table . ".*")->from("multiselect");
        $query->innerJoin($table, $table . ".last_id = multiselect.value");
        $query->where(array('and',
            array("multiselect.from_table" => 'items'),
            array("multiselect.data_table" => $table),
            array("multiselect.row_id" => $last_id)
        ));
        $query->groupBy(array($table . ".last_id"));
        $query->orderBy(array($table . ".sort" => SORT_ASC));

        return $query->all();
    }

}
