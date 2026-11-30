<?php

namespace builder\controllers\backend;

use db\SqlQuery;
use db\SqlDocument;
use admins\models\AdminAuth;
use admins\models\AdminModel;
use blocks\models\BlocksModel;
use content\models\SqlModel;
use plugsystem\GlobalParams;
use plugsystem\models\NotifyModel;

class Builder extends \plugsystem\core\FrontendController {

    function __construct() {
        parent::__construct();
        GlobalParams::set("nav", "builder");
        GlobalParams::set("onlycontent", true);
    }

    public function actionIndex() {
        $data = array();
        $data['rows'] = \builder\models\BuilderConf::all();

        return $this->render("start", $data);
    }

    public function actionDelete($last_id) {
        \db\JsonQuery::delete((int) $last_id, "id", "builders");
        GlobalParams::$helper->redirect("builder/index");
    }

}
