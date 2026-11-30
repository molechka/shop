<?php

namespace mg\controllers\backend;

use mg\models\ArrowModel;
use mg\models\TableModel;
use plugsystem\GlobalParams;
use plugsystem\foradmin\UserAdmin;

class ArrowsMg extends \plugsystem\core\FrontendController {

    public function __construct() {
        parent::__construct();
    }

    public function actionUp($nametable, $id) {
        ArrowModel::up($nametable, $id);
        GlobalParams::$helper->returnback();
    }

    public function actionDown($nametable, $id) {
        ArrowModel::down($nametable, $id);
        GlobalParams::$helper->returnback();
    }

}
