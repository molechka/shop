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

class PageBuilder extends \plugsystem\core\FrontendController {

    function __construct() {
        parent::__construct();
        GlobalParams::set("nav", "builder");
        GlobalParams::set("onlycontent", true);
    }

    public function actionIndex($last_id) {
        $page = \builder\models\BuilderConf::get((int) $last_id);
        if (is_array($page)) {

            $data['page'] = $page;
            $data['rows'] = \builder\models\BuilderConf::all();
            return $this->render("page", $data);
        }
    }

}
