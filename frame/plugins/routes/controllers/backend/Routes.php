<?php

namespace routes\controllers\backend;

use blocks\models\BlocksModel;
use content\models\SqlModel;
use plugsystem\GlobalParams;
use plugsystem\models\NotifyModel;

class Routes extends \plugsystem\core\FrontendController {

    function __construct() {
        parent::__construct();
        GlobalParams::set("nav", "routes");
    }

    public function actionIndex() {
        if ((!\admins\models\AdminAuth::have("routes_see") and ! \admins\models\AdminAuth::have("routes_all"))) {
            \plugsystem\GlobalParams::$helper->redirect("index", true);
            exit;
        }
        $offset = GlobalParams::$helper->c("paginator")->get();
        $data = array();
        $data['rows'] = \db\JsonQuery::all("routes");



        return $this->render("list", $data);
    }

    public function actionDelete($last_id) {
        if ((!\admins\models\AdminAuth::have("routes_delete") and ! \admins\models\AdminAuth::have("routes_all"))) {
            \plugsystem\GlobalParams::$helper->redirect("index", true);
            exit;
        }
        \db\JsonQuery::delete((int) $last_id, "id", "routes");
        GlobalParams::$helper->returnback();
        exit;
    }

}
