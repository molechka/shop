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

class UploadBuilder extends \plugsystem\core\FrontendController {

    function __construct() {
        parent::__construct();
    }

    public function actionIndex() {
        echo \builder\models\BuilderModel::upload();
        exit;
    }

}
