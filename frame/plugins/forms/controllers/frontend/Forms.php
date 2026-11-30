<?php

namespace forms\controllers\frontend;

use forms\models\ContactModel;
use forms\models\ApplicationModel;

class Forms extends \plugsystem\core\FrontendController {

    public function actionIndex() {
        
    }

    public function actionSend($id) {
        \plugsystem\GlobalParams::set("isajax", true);
        $form = \forms\models\FormConfig::get($id);
        if (is_array($form)) {
            \plugsystem\GlobalParams::get("isajax", true);

            $result = \forms\models\FormModel::send($form);
            $json = array('type' => 'success');

            if (!$result) {
                $rows = \plugcomponents\Notify::getAll();
                if (count($rows)) {
                    foreach ($rows as $row) {
                        $json = array('type' => 'error', 'errfield' => $row['type'], 'message' => $row['message']);
                    }
                }
            }
            if ($json['type'] == "success") {
                $json['message'] = "Сообщение успешно отправлено!";
                $form_result = \plugsystem\GlobalParams::get("form_result");
                if (isset($form_result) and is_array($form_result) and count($form_result)) {
                    foreach ($form_result as $key => $val) {
                        $json[$key] = $val;
                    }
                }
            }
            return $json;
        }
    }

}
