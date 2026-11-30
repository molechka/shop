<?php
namespace content\controllers\backend;

use content\models\ArrowModel;
use content\models\TableModel;
use plugsystem\GlobalParams;
use plugsystem\foradmin\UserAdmin;

class ArrowsContent extends \plugsystem\core\FrontendController
{
    public function __construct()
    {
        parent::__construct();
    }

    public function actionUp($nametable, $id)
    {
        ArrowModel::up($nametable, $id);
        GlobalParams::$helper->returnback();
    }

    public function actionDown($nametable, $id)
    {
        ArrowModel::down($nametable, $id);
        GlobalParams::$helper->returnback();
    }
}
