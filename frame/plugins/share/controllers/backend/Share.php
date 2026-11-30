<?php

namespace share\controllers\backend;

use content\models\ArrowModel;
use content\models\TableModel;
use plugsystem\GlobalParams;
use plugsystem\foradmin\UserAdmin;

class Share extends \plugsystem\core\FrontendController {

    public function __construct() {
        if (!\admins\models\AdminAuth::isRoot()) {

            exit;
        }
        parent::__construct();
        GlobalParams::set("nav", "share");
    }

    public function actionIndex() {
        $data = array();
        $data['rows'] = \share\models\ShareModel::getAll();

        return $this->render("list", $data);
    }

    public function actionDoedit($id) {
        if (is_numeric($id)) {
            $result = \share\models\ShareModel::get((int) $id);
            if (isset($result) and is_array($result)) {

                \share\models\ShareModel::update($result, (int) $id);
                GlobalParams::$helper->returnback();
            }
        }
    }

    public function actionEdit($id) {
        if (is_numeric($id)) {
            $result = \share\models\ShareModel::get((int) $id);
            if (isset($result) and is_array($result)) {
                $data = array();
                $data['key'] = $id;
                $data['row'] = $result;
                $data['types'] = \share\models\ShareModel::types();
                $data['params'] = $result['params'];
                $data['params_form'] = $this->render("edit_" . $result['type'], $data);

                return $this->render("edit", $data);
            }
        }
    }

    public function actionFastupdate($id) {
        if (is_numeric($id)) {
            $result = \share\models\ShareModel::get((int) $id);
            if (isset($result) and is_array($result)) {
                \share\models\ShareModel::fastSave($result, (int) $id);
                GlobalParams::$helper->redirect("share/edit/" . $id, true);
            }
        }
    }

    public function actionAdd() {
        $data = array();
        $data['types'] = \share\models\ShareModel::types();
        return $this->render("add", $data);
    }

    public function actionDelete($id) {
        \share\models\ShareModel::delete((int) $id);

        GlobalParams::$helper->returnback();
    }

    public function actionDoadd() {
        $result = \share\models\ShareModel::add();
        if (is_bool($result)) {
            GlobalParams::$helper->returnback();
        }

        GlobalParams::$helper->redirect("share/edit/" . $result, true);
    }

}
