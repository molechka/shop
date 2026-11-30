<?php

namespace share\controllers\backend;

use content\models\ArrowModel;
use content\models\TableModel;
use plugsystem\GlobalParams;
use plugsystem\foradmin\UserAdmin;

class PublishShare extends \plugsystem\core\FrontendController {

    public function __construct() {

        parent::__construct();
    }

    public function actionIndex($type, $table, $id) {
        $shares = $_GET['shares'];
        if (isset($shares) and count($shares)) {
            \share\models\ShareModel::startPublish($type, $table, $id, $shares);
        }
    }

}
