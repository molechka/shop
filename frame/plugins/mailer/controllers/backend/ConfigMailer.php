<?php

namespace mailer\controllers\backend;

use db\SqlDocument;
use mailer\models\MailerModel;
use plugsystem\GlobalParams;

class ConfigMailer extends \plugsystem\core\FrontendController {

    public function __construct() {
        parent::__construct();
        GlobalParams::set("nav", "email");
        if (!(\admins\models\AdminAuth::have("mailer"))) {
            \plugsystem\GlobalParams::$helper->redirect("index", true);
            exit;
        }
    }

    public function actionIndex() {
        $data = array();
        $data['config'] = SqlDocument::get("phpmailer_config", 0);



        return $this->render("config", $data);
    }

    public function actionSave() {
        MailerModel::save();

        GlobalParams::$helper->returnback();
    }

}
