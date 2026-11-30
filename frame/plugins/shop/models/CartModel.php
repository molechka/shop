<?php

namespace shop\models;

class CartModel {

    static function get() {
        $cart = array();
        $session = new \plugsystem\models\SessionModel();
        $cart = $session->get("cart");
        if (!(isset($cart) and is_array($cart))) {
            $cart = array();
        }
        return $cart;
    }

    static function remove($last_id) {
        $cart = CartModel::get();
        if (isset($cart[$last_id])) {
            unset($cart[$last_id]);
        }
        CartModel::save($cart);
    }

    static function update() {
        $cart = CartModel::get();
        $post = \yii::$app->request->post();
        if (count($cart) > 0) {
            foreach ($cart as $last_id => $count) {
                if (isset($post['item_' . $last_id]) and is_numeric($post['item_' . $last_id])
                        and (int) $post['item_' . $last_id]) {
                    $count = (int) $post['item_' . $last_id];
                }
                $cart[$last_id] = $count;
            }
            CartModel::save($cart);
        }
    }

    static function getFilled() {
        $cart_saved = \plugsystem\GlobalParams::get("cart_saved");
        if (isset($cart_saved) and is_array($cart_saved) and count($cart_saved) > 0) {
            return $cart_saved;
        }

        $cart = CartModel::get();
        if (count($cart) > 0) {
            $query = new \yii\db\Query();
            $query->select("*")->from("items");
            $where = array('and', array('enable' => 1));
            $where_or = array('or');
            foreach ($cart as $last_id => $count) {
                $where_or[] = array("last_id" => (int) $last_id);
            }
            $where[] = $where_or;
            $query->where($where);
            $rows = $query->all();
            if (count($rows)) {
                foreach ($rows as $key => $row) {
                    $count_item = $cart[$row['last_id']];
                    $row['count'] = $count_item;
                    $row['subtotal'] = $count_item * $row['price'];
                    $rows[$key] = $row;
                }
            }
            \plugsystem\GlobalParams::set("cart_saved", $rows);

            return $rows;
        }

        return null;
    }

    static function save($cart) {
        $session = new \plugsystem\models\SessionModel();
        $session->set("cart", $cart);
        return true;
    }

    static function total() {
        $total = 0;
        $total_save = \plugsystem\GlobalParams::get("cart_total");
        if (isset($total_save) and is_numeric($total_save)) {
            return $total_save;
        }
        $cart = CartModel::get();

        if (count($cart) > 0) {
            $query = new \yii\db\Query();
            $query->select("*")->from("items");
            $where = array('and', array('enable' => 1));
            $where_or = array('or');
            foreach ($cart as $last_id => $count) {
                $where_or[] = array("last_id" => (int) $last_id);
            }
            $where[] = $where_or;
            $query->where($where);
            $rows = $query->all();
            if (count($rows)) {
                foreach ($rows as $row) {
                    $count_item = $cart[$row['last_id']];
                    $subtotal = $count_item * $row['price'];

                    $total += $subtotal;
                }
            }
            \plugsystem\GlobalParams::set("cart_total", $total);
        }

        return $total;
    }

    static function count() {
        $total = 0;
        $total_save = \plugsystem\GlobalParams::get("cart_count");
        if (isset($total_save) and is_numeric($total_save)) {
            return $total_save;
        }
        $cart = CartModel::get();

        if (count($cart) > 0) {
            $query = new \yii\db\Query();
            $query->select("*")->from("items");
            $where = array('and', array('enable' => 1));
            $where_or = array('or');
            foreach ($cart as $last_id => $count) {
                $where_or[] = array("last_id" => (int) $last_id);
            }
            $where[] = $where_or;
            $query->where($where);
            $rows = $query->all();
            if (count($rows)) {
                foreach ($rows as $row) {
                    $count_item = $cart[$row['last_id']];
                    $total += $count_item;
                }
            }
            \plugsystem\GlobalParams::set("cart_count", $total);
        }

        return $total;
    }

    static function add($item, $count = 1) {
        $get_vars = \yii::$app->request->get();
        if (isset($get_vars['count']) and is_numeric($get_vars['count']) and (int) $get_vars['count'] > 0) {
            $count = $get_vars['count'];
        }
        $cart = CartModel::get();
        if (!isset($cart[$item['last_id']])) {
            $cart[$item['last_id']] = 0;
        }
        $cart[$item['last_id']] += $count;
        CartModel::save($cart);
        return true;
    }

}
