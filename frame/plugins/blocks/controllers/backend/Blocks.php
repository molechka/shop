<?php

namespace blocks\controllers\backend;

use blocks\models\BlocksModel;
use content\models\SqlModel;
use plugsystem\GlobalParams;
use plugsystem\models\NotifyModel;
use Lazer\Classes\Database as Lazer;

class Blocks extends \plugsystem\core\FrontendController {

    function __construct() {
        parent::__construct();
        GlobalParams::set("nav", "blocks");
    }

    public function actionIndex() {
        if (!(\admins\models\AdminAuth::have("block_see"))) {
            \plugsystem\GlobalParams::$helper->redirect("index", true);
            exit;
        }
        GlobalParams::set("subnav", "blocks");
        $offset = GlobalParams::$helper->c("paginator")->get();
        $data = array();
        $data['rows'] = \db\JsonQuery::all("blocks");




        return $this->render("list", $data);
    }

    public function actionLoadtype($id) {
        $result = \blocks\models\BlockType::showAdd($id);
        echo $result;
        exit;
    }

    public function actionEnable($id) {
        if (!(\admins\models\AdminAuth::have("block_see"))) {
            \plugsystem\GlobalParams::$helper->redirect("index", true);
            exit;
        }
        $block = \db\JsonQuery::get((int) $id, "blocks");
        if (is_object($block)) {
            if ($block->status == 1) {
                $block->status = 0;
            } else {
                $block->status = 1;
            }
            $block->save();
        }

        GlobalParams::$helper->returnback();
    }

    public function actionOps() {
        if (!(\admins\models\AdminAuth::have("block_see"))) {
            \plugsystem\GlobalParams::$helper->redirect("index", true);
            exit;
        }
        if (isset($_POST['ids']) and is_array($_POST['ids']) and count($_POST['ids']) > 0
                and isset($_POST['op']) and in_array($_POST['op'], array("enable", "disable", "delete"))) {
            foreach ($_POST['ids'] as $id) {
                if (is_numeric($id) and (int) $id > 0) {


                    if ($_POST['op'] == "enable" or $_POST['op'] == "disable") {
                        $block = \db\JsonQuery::get((int) $id, "blocks");
                        if (is_object($block)) {

                            if ($_POST['op'] == "enable") {
                                $block->status = 1;
                            } else {
                                $block->status = 0;
                            }
                            $block->save();
                        }
                    } else {
                        \db\JsonQuery::delete((int) $id, "id", "blocks");
                    }
                }
            }
        }
        GlobalParams::$helper->returnback();
    }

    public function actionDelete($last_id) {
        if (!(\admins\models\AdminAuth::have("block_delete"))) {
            \plugsystem\GlobalParams::$helper->redirect("index", true);
            exit;
        }
        \db\JsonQuery::delete((int) $last_id, "id", "blocks");
        GlobalParams::$helper->returnback();
        exit;
    }

}
