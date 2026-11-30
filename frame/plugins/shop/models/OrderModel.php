<?php

namespace shop\models;

class OrderModel {

    static function get($order) {

        $query = new \yii\db\Query();
        $query->select(array("items.*", "order_items.price", "order_items.subprice as subtotal", "order_items.count"))->from("order_items");
        $query->innerJoin("items", "items.last_id = order_items.item_id");
        $query->groupBy(array("items.last_id"));
        $query->where(array("order_items.order_id" => $order['last_id']));

        $order['items'] = $query->all();
        if (isset($order['user_id'])) {
            $order['user'] = \db\SqlQuery::get(array("last_id" => $order['user_id']), "users");
        }

        return $order;
    }

    static function create() {
        $cart = CartModel::getFilled();
        $post = \yii::$app->request->post();
        if (!(isset($post['phone']) and is_string($post['phone']) and strlen($post['phone']) > 0)) {
            \plugsystem\models\NotifyModel::add("Вы не указали телефон!");
            return false;
        }
        if (!(isset($post['addr']) and is_string($post['addr']) and strlen($post['addr']) > 0)) {
            \plugsystem\models\NotifyModel::add("Вы не указали адрес!");
            return false;
        }
        $new_order = array();
        $new_order['addr'] = strip_tags($post['addr']);
        $new_order['phone'] = strip_tags($post['phone']);
        $new_order['price'] = CartModel::total();
        $new_order['enable'] = 1;
        if (\user\models\UserModel::isLogin()) {
            $user = \user\models\UserModel::getMy();
            $new_order['user_id'] = $user['last_id'];

            $addr_row = \db\SqlQuery::get(array("and", array("addr" => $new_order['addr']), array("user" => $user['last_id'])), 'user_addrs');
            if (!(isset($addr_row) and is_array($addr_row))) {
                $new_addr = array();
                $new_addr['user'] = $user['last_id'];

                $new_addr['addr'] = $new_order['addr'];
                $new_addr['enable'] = 1;
                \db\SqlQuery::insert($new_addr, 'user_addrs');
            }

            $phone_row = \db\SqlQuery::get(array("and", array("phone" => $new_order['phone']), array("user" => $user['last_id'])), 'user_phones');
            if (!(isset($phone_row) and is_array($phone_row))) {
                $new_phone = array();
                $new_phone['user'] = $user['last_id'];

                $new_phone['phone'] = $new_order['phone'];
                $new_phone['enable'] = 1;
                \db\SqlQuery::insert($new_phone, 'user_phones');
            }
        }
        $new_order['last_id'] = \db\SqlQuery::insert($new_order, "orders");
        foreach ($cart as $item) {
            $suborder = array();
            $suborder['order_id'] = $new_order['last_id'];
            $suborder['item_id'] = $item['last_id'];
            $suborder['count'] = $item['count'];
            $suborder['price'] = $item['price'];
            $suborder['subprice'] = $item['count'] * $item['price'];
            \db\SqlQuery::insert($suborder, 'order_items');
        }
        CartModel::save(array());
        return $new_order;
    }

}
