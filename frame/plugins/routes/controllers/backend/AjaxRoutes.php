<?php

namespace routes\controllers\backend;

use blocks\models\BlocksModel;
use content\models\SqlModel;
use plugsystem\GlobalParams;
use plugsystem\models\NotifyModel;
use routes\models\RoutesModel;

class AjaxRoutes extends \plugsystem\core\FrontendController {

    public function actionShow() {
        if ((!\admins\models\AdminAuth::have("routes_see") and ! \admins\models\AdminAuth::have("routes_all"))) {
            echo "";
            exit;
        }
        if (isset($_GET['url']) and is_string($_GET['url'])) {
            $result = RoutesModel::get($_GET['url']);

            if (is_object($result)) {
                $data = array();
                $data['route'] = $result;
                echo $this->render("ajax_block", $data);
            }
        }
        exit;
    }

    public function actionSave() {
        $json = array('token' => GlobalParams::$helper->c("csrf")->get(), 'type' => 'error', 'message' => 'Ошибка!!');
        if (isset($_GET['url']) and is_string($_GET['url'])) {
            $result = RoutesModel::get($_GET['url']);

            if (is_object($result)) {
                $result_operation = RoutesModel::ajaxUpdate($result);
                if ($result_operation) {
                    $json['type'] = "success";
                    $json['message'] = "Данные успешно сохранены!";
                } else {
                    $all = NotifyModel::getAll();
                    $json['type'] = "error";
                    if (isset($all[0])) {
                        $json['message'] = $all[0];
                    } else {
                        $json['message'] = "Произошла ошибка!";
                    }
                }
                //  $json['type']="success";
            }
        }
        echo json_encode($json);
        exit;
    }

}
