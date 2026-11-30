<?php

namespace params\controllers\backend;

use db\SqlDocument;
use params\models\ParamsModel;
use plugsystem\GlobalParams;
use plugsystem\models\NotifyModel;
use admins\models\AdminAuth;
use plugcomponents\Notify;

class Params extends \plugsystem\core\FrontendController {

    public function __construct() {
        parent::__construct();
        GlobalParams::set("nav", "params");
        GlobalParams::set("subnav", "params");
        if (!AdminAuth::have("all")) {
            GlobalParams::$helper->redirect("index", true);
        }
    }

    public function actionIndex() {
        $data = array();
        $data['rows'] = SqlDocument::all("params_list");


        return $this->render("list", $data);
    }

    public function actionAdd() {
        $result = ParamsModel::add();
        if (!is_bool($result)) {
            GlobalParams::$helper->redirect("params/fields/index/" . $result);
        } else {
            Notify::add("Произошла ошибка!");
            GlobalParams::$helper->returnback();
        }
    }

    public function actionDelete($last_id) {
        \db\SqlDocument::delete("params_list", (int) $last_id);
        GlobalParams::$helper->returnback();
    }

}
