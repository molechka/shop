<?php

namespace menu\controllers\backend;

use blocks\models\BlocksModel;
use content\models\SqlModel;
use plugsystem\GlobalParams;
use plugsystem\models\NotifyModel;

class Menu extends \plugsystem\core\FrontendController {

    function __construct() {
        parent::__construct();
        GlobalParams::set("nav", "menu");
        GlobalParams::set("subnav", "menu");
    }

    public function actionIndex() {
        if (!(\admins\models\AdminAuth::have("menu_see"))) {
            \plugsystem\GlobalParams::$helper->redirect("index", true);
            exit;
        }
        $offset = GlobalParams::$helper->c("paginator")->get();
        $data = array();
        $data['rows'] = \db\JsonQuery::all("menus");



        return $this->render("list", $data);
    }

    public function actionAdd() {
        if (!(\admins\models\AdminAuth::have("menu_create"))) {
            \plugsystem\GlobalParams::$helper->redirect("index", true);
            exit;
        }
        $data = array();
        return $this->render("add", $data);
    }

    public function actionDoadd() {
        if (!(\admins\models\AdminAuth::have("menu_create"))) {
            \plugsystem\GlobalParams::$helper->redirect("index", true);
            exit;
        }
        \menu\models\MenuModel::add();
    }

    public function actionDelete($last_id) {
        if (!(\admins\models\AdminAuth::have("menu_delete"))) {
            \plugsystem\GlobalParams::$helper->redirect("index", true);
            exit;
        }
        \db\JsonQuery::delete((int) $last_id, "id", "menus");
        GlobalParams::$helper->returnback();
        exit;
    }

}
