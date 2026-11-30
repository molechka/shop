<?php

namespace user\models;

class AddrModel {

    static function all($default_first = false) {
        $user = UserModel::getMy();
        $query = new \yii\db\Query();
        $query->select("*")->from("user_addrs");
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

        if (!(isset($post['addr']) and is_string($post['addr']) and strlen($post['addr']) > 0)) {
            \plugsystem\models\NotifyModel::add("Вы не указали адрес!");
            return false;
        }

        $new_addr = array();
        $new_addr['user'] = $user['last_id'];

        $new_addr['addr'] = strip_tags($post['addr']);
        $new_addr['enable'] = 1;
        \db\SqlQuery::insert($new_addr, 'user_addrs');
        return true;
    }

}
