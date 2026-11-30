<?php

namespace blocks\controllers\backend;

use blocks\models\BlocksModel;
use content\models\SqlModel;
use plugsystem\GlobalParams;
use plugsystem\models\NotifyModel;

class UpdateBlocks extends \plugsystem\core\FrontendController {

    function __construct() {
        parent::__construct();
        GlobalParams::set("nav", "blocks");
    }

    public function actionIndex($id) {
        if ((!\admins\models\AdminAuth::have("block_see") and ! \admins\models\AdminAuth::have("block_" . $id))) {
            \plugsystem\GlobalParams::$helper->redirect("index", true);
            exit;
        }
        $block = BlocksModel::get($id);
        if (is_array($block)) {
            GlobalParams::set("nav", "blocks");
            GlobalParams::set("subnav", "block" . $id);

            $data = array();
            $data['block'] = $block;
            $data['types'] = \content\models\TableConfig::eventTypes();
            return $this->render("edit", $data);
        }
    }

    public function actionAjaxedit($id) {
        if ((!\admins\models\AdminAuth::have("block_see") and ! \admins\models\AdminAuth::have("block_" . $id))) {
            \plugsystem\GlobalParams::$helper->redirect("index", true);
            exit;
        }

        $json = array('type' => 'success');
        $block = BlocksModel::get($id, false);

        if (is_array($block)) {
            $result = BlocksModel::update($block);
            if (!$result) {
                $rows = \plugcomponents\Notify::getAll();

                if (count($rows)) {
                    foreach ($rows as $row) {
                        $json = array('type' => 'error', 'message' => $row['message']);
                    }
                }
            }
        } else {
            $json = array('type' => 'error', 'message' => 'Блок не найден!');
        }
        if ($json['type'] == "success") {
            $json['link'] = GlobalParams::$helper->link("blocks/update/" . $id);
        }

        echo json_encode($json);
        exit;
    }

}
