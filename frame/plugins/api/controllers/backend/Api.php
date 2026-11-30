<?php

namespace api\controllers\backend;

use plugsystem\GlobalParams;
use plugsystem\foradmin\UserAdmin;

class Api extends \plugsystem\core\FrontendController {

    public function __construct() {
        parent::__construct();
        GlobalParams::set("nav", "api");
    }

    public function actionIndex() {
        $files = scandir(GlobalParams::getDocumentRoot() . "/frame/plugins/api/controllers/frontend/");
        $methods = array();
        $config = new \api\config();
        if (count($files)) {
            foreach ($files as $file) {
                if ($file != "." and $file != "..") {


                    $file = str_replace(".php", "", $file);

                    $class = "\\api\\controllers\\frontend\\" . $file;
                    $obj = new $class();
                    $methods = array_merge($methods, $obj->methods());
                }
            }
        }
        $data = array();
        $data['methods'] = $methods;

        return $this->render("api", $data);
    }

}
