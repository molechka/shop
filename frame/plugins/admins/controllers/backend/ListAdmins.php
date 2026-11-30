<?php

namespace admins\controllers\backend;

use db\SqlQuery;
use db\SqlDocument;
use admins\models\AdminAuth;
use admins\models\AdminModel;
use blocks\models\BlocksModel;
use content\models\SqlModel;
use plugsystem\GlobalParams;
use plugsystem\models\NotifyModel;

class ListAdmins extends \plugsystem\core\FrontendController {

    public function __construct() {
        parent::__construct();
        if (!AdminAuth::have("admin")) {
            \plugsystem\GlobalParams::$helper->redirect("index", true);
        }
        GlobalParams::set("nav", "admins");
    }

    public function actionIndex() {
        $offset = GlobalParams::$helper->c("paginator")->get();
        $data = array();
        $data['rows'] = AdminModel::getAll();
        $data['access'] = AdminModel::getAccess();

        return $this->render("list", $data);
    }

    public function actionEdit($key) {
        $admin = SqlDocument::get("admins", $key);
        if (is_array($admin)) {
            $data = array();
            $data['admin'] = $admin;
            $data['key_admin'] = $key;
            $data['access'] = AdminModel::getAccess();
            return $this->render("edit", $data);
        }
    }

    public function actionDoedit($key) {
        $admin = SqlDocument::get("admins", $key);
        if (is_array($admin)) {
            AdminModel::update($admin, $key);
        }
        GlobalParams::$helper->returnback();
        exit;
    }

    public function actionDelete($key) {
        SqlDocument::delete("admins", $key);
        GlobalParams::$helper->returnback();
        exit;
    }

    public function actionAdd() {
        AdminModel::doAdd();
        GlobalParams::$helper->returnback();
        exit;
    }

}
