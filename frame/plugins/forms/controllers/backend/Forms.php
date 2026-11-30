<?php

namespace forms\controllers\backend;

use blocks\models\BlocksModel;
use content\models\SqlModel;
use plugsystem\GlobalParams;
use plugsystem\models\NotifyModel;

class Forms extends \plugsystem\core\FrontendController {

    function __construct() {
        parent::__construct();
        GlobalParams::set("nav", "forms");
    }

    public function actionIndex() {
        if (!\admins\models\AdminAuth::have("forms_see")) {
            \plugcomponents\Notify::add("У вас нету доступа к просмотру форм!");
            \plugsystem\GlobalParams::$helper->returnback();
            exit;
        }
        $data = array();
        $data['rows'] = \db\JsonQuery::all("forms");
        GlobalParams::set("subnav", "allforms");
        return $this->render("list", $data);
    }

    public function actionDelete() {
        if (!\admins\models\AdminAuth::have("forms_delete")) {
            \plugcomponents\Notify::add("У вас нету доступа к удалению форм!");
            \plugsystem\GlobalParams::$helper->returnback();
            exit;
        }
        if (isset($_POST['form_id']) and is_numeric($_POST['form_id'])) {
            \forms\models\FormConfig::delete((int) $_POST['form_id']);
            GlobalParams::$helper->returnback();
        }
    }

    public function actionAdd() {
        $params = GlobalParams::params();

        $data = array();
        if (!(isset($params['ismongodb']) and $params['ismongodb'] == true)) {
            $data['fields'] = \content\models\TableConfig::fields();
        } else {
            $data['fields'] = \mg\core\CollectionModel::fields();
        }
        $data['ismongodb'] = false;
        if (class_exists(("\\mg\MongoQuery"))) {
            $data['ismongodb'] = true;
        }
        GlobalParams::set("subnav", "allforms");
        return $this->render("add", $data);
    }

    public function actionAjaxadd() {
        $result = \forms\models\FormConfig::add();
        $json = array('type' => 'success');
        if (!\admins\models\AdminAuth::have("forms_create")) {
            echo json_encode(array("type" => 'error', 'message' => 'У вас нету доступа для создания!'));
            exit;
        }
        if (!$result) {
            $rows = \plugcomponents\Notify::getAll();
            if (count($rows)) {
                foreach ($rows as $row) {
                    $json = array('type' => 'error', 'message' => $row['message']);
                }
            }
        }
        if ($json['type'] == "success") {
            $json['link'] = GlobalParams::$helper->link("forms/index");
        }
        echo json_encode($json);
        exit;
    }

}
