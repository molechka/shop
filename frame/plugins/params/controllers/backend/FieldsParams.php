<?php

namespace params\controllers\backend;

use params\models\ParamsModel;
use plugsystem\GlobalParams;
use plugsystem\models\NotifyModel;
use admins\models\AdminAuth;

class FieldsParams extends \plugsystem\core\FrontendController {

    public function __construct() {
        parent::__construct();
        GlobalParams::set("nav", "params");
        GlobalParams::set("subnav", "params");
        if (!AdminAuth::have("all")) {
            GlobalParams::$helper->redirect("index", true);
        }
    }

    public function actionIndex($key) {
        $param = \db\SqlDocument::get("params_list", (int) $key);
        if (is_array($param)) {
            GlobalParams::set("subnav", "params_" . $param['name']);
            $param['last_id'] = $key;
            $data = array();
            $data['param'] = $param;
            $data['fields'] = \content\models\TableConfig::fields();


            return $this->render("list_fields", $data);
        }
    }

    public function actionAdd($key) {
        $param = \db\SqlDocument::get("params_list", (int) $key);

        if (is_array($param)) {
            $param['last_id'] = $key;
            ParamsModel::addField($param);
        }
        //  exit;
        GlobalParams::$helper->returnback();
        exit;
    }

    public function actionDelete($key, $field_key) {
        $param = \db\SqlDocument::get("params_list", (int) $key);

        if (is_array($param)) {
            $param['last_id'] = $key;
            ParamsModel::deleteField($param, $field_key);
        }
        //  exit;
        GlobalParams::$helper->returnback();
        exit;
    }

}
