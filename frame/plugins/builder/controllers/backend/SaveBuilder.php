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

class SaveBuilder extends \plugsystem\core\FrontendController {

    function __construct() {
        parent::__construct();
        GlobalParams::set("onlycontent", true);
    }

    public function actionIndex() {


        if (isset($_POST['localstorage'])) {
            \builder\models\BuilderConf::add($_POST['localstorage']);
        }

        GlobalParams::$helper->redirect("/index");
    }

    public function actionPage($id) {
        if (isset($_POST['localstorage'])) {
            $page = \builder\models\BuilderConf::get($id, false);

            if (is_object($page)) {
                \builder\models\BuilderConf::update($page, $_POST['localstorage']);
            }
        }
        GlobalParams::$helper->returnback();
    }

}
