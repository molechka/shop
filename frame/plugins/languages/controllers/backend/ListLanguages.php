<?php

namespace languages\controllers\backend;

use db\SqlDocument;
use admins\models\AdminAuth;
use blocks\models\BlocksModel;
use languages\models\LanguagesModel;
use plugsystem\GlobalParams;
use plugsystem\models\NotifyModel;

class ListLanguages extends \plugsystem\core\FrontendController {

    public function __construct() {
        parent::__construct();
        GlobalParams::set("nav", "languages");
        GlobalParams::set("subnav", "list");
        if (!AdminAuth::have("all")) {
            GlobalParams::$helper->redirect("index", true);
        }
    }

    public function actionIndex() {
        $offset = GlobalParams::$helper->c("paginator")->get();
        $data = array();
        $data['rows'] = SqlDocument::all("code_languages");

        return $this->render("list", $data);
    }

    public function actionAdd() {
        $result = LanguagesModel::doAdd();
        GlobalParams::$helper->returnback();
    }

    public function actionDefault($key) {
        LanguagesModel::setDefault($key);


        GlobalParams::$helper->returnback();
    }

    public function actionDelete($last_id) {
        SqlDocument::delete("code_languages", $last_id);

        GlobalParams::$helper->returnback();
        exit;
    }

}
