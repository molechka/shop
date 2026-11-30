<?php

namespace user\controllers\frontend;

use plugsystem\GlobalParams;

class LkUser extends \plugsystem\core\FrontendController {

    function __construct() {
        parent::__construct();
        if (!\user\models\UserModel::isLogin()) {
            GlobalParams::$helper->redirect("/user/login/index");
        }
    }

    function actionIndex() {
        $user = \user\models\UserModel::getMy();
        $paginator = new \plugcomponents\Paginator();
        $offset = $paginator->get();
        $limit = 20;
        $data = array();
        $query = new \yii\db\Query();
        $query->select("*")->from("orders");
        $query->orderBy(array("last_id" => SORT_DESC));
        $query->where(array("user_id" => $user['last_id']));
        $data['count'] = $query->count();
        $query->limit($limit);
        $query->offset($offset);
        $data['rows'] = $query->all();
        $data['pages'] = $paginator->show($data['count'], $offset, $limit);
        return $this->render("list", $data);
    }

    function actionShow($last_id) {
        $user = \user\models\UserModel::getMy();
        if (isset($last_id) and is_numeric($last_id) and (int) $last_id > 0) {
            $order = \db\SqlQuery::get(array("and", array("last_id" => (int) $last_id), array("user_id" => $user['last_id'])), "orders");

            if (isset($order) and is_array($order)) {
                $order = \shop\models\OrderModel::get($order);
                $data = array();
                $data['order'] = $order;
                return $this->render("order", $data);
            }
        }
    }

    public function actionLogout() {
        $session = new \plugsystem\models\SessionModel();
        $session->delete("user_auth");
        GlobalParams::$helper->redirect("/user/login/index");
    }

}
