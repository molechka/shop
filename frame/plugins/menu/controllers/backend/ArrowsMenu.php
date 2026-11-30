<?php

namespace menu\controllers\backend;

use menu\models\ArrowModel;
use content\models\TableModel;
use plugsystem\GlobalParams;
use plugsystem\foradmin\UserAdmin;

class ArrowsMenu extends \plugsystem\core\FrontendController {

    public function __construct() {
        parent::__construct();
    }

    public function actionUp($menu_id, $id, $subid) {
        if (!(\admins\models\AdminAuth::have("menu_see"))) {
            \plugsystem\GlobalParams::$helper->redirect("index", true);
            exit;
        }
        ArrowModel::up($menu_id, $id, $subid);
        GlobalParams::$helper->returnback();
    }

    public function actionDown($menu_id, $id, $subid) {
        if (!(\admins\models\AdminAuth::have("menu_see"))) {
            GlobalParams::$helper->redirect("index", true);
            exit;
        }
        ArrowModel::down($menu_id, $id, $subid);
        GlobalParams::$helper->returnback();
    }

}
