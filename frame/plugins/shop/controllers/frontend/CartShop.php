<?php

namespace shop\controllers\frontend;

use plugsystem\GlobalParams;

class CartShop extends \plugsystem\core\FrontendController {

    public function actionIndex() {
        $cart = \shop\models\CartModel::getFilled();

        $data = array();
        if (isset($cart) and is_array($cart) and count($cart)) {
            $data['cart'] = $cart;
            $data['cart_total'] = \shop\models\CartModel::total();
            $data['addr_default'] = "";
            $data['phone_default'] = "";
            if (\user\models\UserModel::isLogin()) {
                $data['addrs'] = \user\models\AddrModel::all(true);

                if (isset($data['addrs'][0]['addr'])) {
                    $data['addr_default'] = $data['addrs'][0]['addr'];
                }

                $data['phones'] = \user\models\PhoneModel::all(true);

                if (isset($data['phones'][0]['phone'])) {
                    $data['addr_default'] = $data['phones'][0]['addr'];
                }
            }
        }

        return $this->render("cart", $data);
    }

    public function actionAdd($item_id) {
        if (isset($item_id) and is_numeric($item_id) and (int) $item_id > 0) {
            $item = \db\SqlQuery::get(array("and", array("enable" => 1), array("last_id" => $item_id)), "items");
            if (isset($item) and is_array($item)) {
                $result = \shop\models\CartModel::add($item);

                GlobalParams::$helper->returnback();
            }
        }
    }

    public function actionCreate() {
        $count = \shop\models\CartModel::count();
        if ($count > 0) {
            $result = \shop\models\OrderModel::create();
            if (isset($result) and is_array($result)) {
                GlobalParams::$helper->redirect("/shop/cart/finish/" . $result['last_id']);
            } else {
                GlobalParams::$helper->returnback();
            }
        }
    }

    public function actionFinish($last_id) {
        if (isset($last_id) and is_numeric($last_id) and (int) $last_id > 0) {
            $data = array();
            $data['order_id'] = $last_id;
            return $this->render("finish", $data);
        }
    }

    public function actionRemove($last_id) {
        \shop\models\CartModel::remove($last_id);
        GlobalParams::$helper->returnback();
    }

    public function actionUpdate() {
        \shop\models\CartModel::update();

        GlobalParams::$helper->returnback();
    }

}
