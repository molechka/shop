<?php

namespace user\models;

class PhoneModel {

    static function all($default_first = false) {
        $user = UserModel::getMy();
        $query = new \yii\db\Query();
        $query->select("*")->from("user_phones");
        $query->orderBy(array("sort" => SORT_ASC));
        if ($default_first) {
            $query->orderBy(array("isdefault" => SORT_DESC));
        }
        $query->where(array("and", array("enable" => 1), array("user" => $user['last_id'])));
        return $query->all();
    }

    static function add() {
        $user = UserModel::getMy();
        $post = \yii::$app->request->post();

        if (!(isset($post['phone']) and is_string($post['phone']) and strlen($post['phone']) > 0)) {
            \plugsystem\models\NotifyModel::add("Вы не указали телефон!");
            return false;
        }

        $new_addr = array();
        $new_addr['user'] = $user['last_id'];

        $new_addr['phone'] = strip_tags($post['phone']);
        $new_addr['enable'] = 1;
        \db\SqlQuery::insert($new_addr, 'user_phones');
        return true;
    }

}
