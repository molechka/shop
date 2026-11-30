<?php

namespace builder\controllers\frontend;

use db\SqlQuery;
use db\SqlDocument;
use blocks\models\BlocksModel;
use content\models\SqlModel;
use plugsystem\GlobalParams;
use plugsystem\models\NotifyModel;

class Builder extends \plugsystem\core\FrontendController {

    function __construct() {
        parent::__construct();
        GlobalParams::set("nav", "builder");
        GlobalParams::set("onlycontent", true);
    }

    public function actionIndex($id) {
        $page = \builder\models\BuilderConf::get((int) $id);
        if (is_array($page)) {
            $m = new \plugcomponents\Csrf();

            $html = $page['html'];
            $html = str_replace("{csrf}", $m->get(), $html);
            $html = str_replace("{title}", GlobalParams::getTitle(), $html);
            $html = str_replace("{keywords}", GlobalParams::getKeywords(), $html);
            $html = str_replace("{description}", GlobalParams::getDescription(), $html);
            return $html;
        }
    }

}
