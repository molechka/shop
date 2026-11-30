<?php

namespace blocks\controllers\backend;

use blocks\models\BlocksModel;
use content\models\SqlModel;
use plugsystem\GlobalParams;
use plugsystem\models\NotifyModel;

class AddBlocks extends \plugsystem\core\FrontendController {

    function __construct() {
        parent::__construct();
        if (!\admins\models\AdminAuth::have("block_create")) {
            \plugsystem\GlobalParams::$helper->redirect("index", true);
            exit;
        }
        GlobalParams::set("nav", "blocks");
    }

    public function actionIndex() {
        GlobalParams::set("subnav", "blocks");
        $data = array();
        $data['types'] = \content\models\TableConfig::eventTypes();
        return $this->render("add", $data);
    }

    public function actionAjaxadd() {
        $result = BlocksModel::add();
        $json = array('type' => 'success');

        if (!$result) {
            $rows = \plugcomponents\Notify::getAll();

            if (count($rows)) {
                foreach ($rows as $row) {
                    $json = array('type' => 'error', 'message' => $row['message']);
                }
            }
        }
        if ($json['type'] == "success") {
            $json['link'] = GlobalParams::$helper->link("blocks/update/" . $result->id);
        }

        echo json_encode($json);
        exit;
    }

}
