<?php

namespace builder\controllers\backend;

use db\SqlQuery;
use db\SqlDocument;
use admins\models\AdminAuth;
use admins\models\AdminModel;
use blocks\models\BlocksModel;
use content\models\SqlModel;
use plugsystem\GlobalParams;
use plugsystem\models\NotifyModel;

class PreviewBuilder extends \plugsystem\core\FrontendController {

    function __construct() {
        parent::__construct();
        GlobalParams::set("onlycontent", true);
    }

    public function actionIndex() {


        $preview = \builder\models\BuilderModel::preview();
        if (is_string($preview)) {
            return $preview;
        } else {
            return "404";
        }
    }

}
