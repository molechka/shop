<?php

namespace routes\controllers\backend;

use blocks\models\BlocksModel;
use content\models\SqlModel;
use plugsystem\GlobalParams;
use plugsystem\models\NotifyModel;
use routes\models\RoutesModel;

class AddRoutes extends \plugsystem\core\FrontendController {

    public function __construct() {
        parent::__construct();
        if ((!\admins\models\AdminAuth::have("routes_see") and ! \admins\models\AdminAuth::have("routes_all"))) {
            \plugsystem\GlobalParams::$helper->redirect("index", true);
            exit;
        }
    }

    public function actionIndex() {

        $data = array();
        return $this->render("add", $data);
    }

    public function actionDoadd() {
        $result = RoutesModel::doAdd();
        if ($result) {
            NotifyModel::add("Успешно добавлено!");
            GlobalParams::$helper->redirect("routes/list/index");
        } else {
            GlobalParams::$helper->returnback();
        }

        exit;
    }

}
