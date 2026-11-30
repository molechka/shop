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

class Admins extends \plugsystem\core\FrontendController {

    public function actionIndex() {
        AdminAuth::logout();
        GlobalParams::$helper->redirect("/");
    }

    public function actionEdit() {
        if (!AdminAuth::isRoot()) {
            $data = array();

            return $this->render("edit", $data);
        }
    }

    public function actionDoedit() {
        if (!AdminAuth::isRoot()) {
            $my = AdminAuth::getMy();
            AdminModel::updatePassword($my);
        }

        GlobalParams::$helper->redirect('index');
    }

}
