<?php

namespace admins\controllers\backend;

use db\SqlQuery;
use db\SqlDocument;
use admins\models\AdminAuth;
use admins\models\RulesModel;
use blocks\models\BlocksModel;
use content\models\SqlModel;
use plugsystem\GlobalParams;
use plugsystem\models\NotifyModel;

class RulesAdmins extends \plugsystem\core\FrontendController {

    public function __construct() {
        parent::__construct();
        exit;
        // if (!AdminAuth::have("all")) {
        //     GlobalParams::$helper->redirect("index", true);
        // }
    }

    public function actionIndex() {
        $offset = GlobalParams::$helper->c("paginator")->get();
        $data = array();
        $data['rows'] = SqlDocument::all("admin_access");

        return $this->render("list", $data);
    }

    public function actionAdd() {
        RulesModel::add();
        GlobalParams::$helper->returnback();
    }

    public function actionDelete($key) {
        MongoDocument::delete("admin_access", (int) $key);
        GlobalParams::$helper->returnback();
    }

}
