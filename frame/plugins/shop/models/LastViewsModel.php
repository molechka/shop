<?php

namespace shop\models;

class LastViewsModel {

    static function add($item_id) {
        if (\user\models\UserModel::isLogin()) {
            $user = \user\models\UserModel::getMy();
            \db\SqlQuery::delete('last_views', array("and", array("item" => $item_id), array('user_id' => $user['last_id'])));
            $new_view = array();
            $new_view['user_id'] = $user['last_id'];
            $new_view['item'] = $item_id;
            $new_view['enable'] = 1;
            \db\SqlQuery::insert($new_view, 'last_views');
        }
    }

    static function all() {
        if (!\user\models\UserModel::isLogin()) {
            return array();
        }
        $user = \user\models\UserModel::getMy();

        $query = new \yii\db\Query();
        $query->select(array("items.*"))->from("last_views");
        $query->innerJoin("items", "items.last_id = last_views.item");
        $query->groupBy(array("items.last_id"));
        $query->orderBy(array("last_views.last_id" => SORT_DESC));
        $query->where(array("last_views.user_id" => $user['last_id']));
        $result = $query->all();

        if (count($result) > 0) {
            foreach ($result as $key => $row) {
                if (!(isset($row['image']) and is_string($row['image']) and strlen($row['image']) > 0)) {
                    $row['image'] = "https://via.placeholder.com/300x300";
                }

                $result[$key] = $row;
            }
        }
        return $result;
    }

}
