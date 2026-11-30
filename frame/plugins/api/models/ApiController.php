<?php

namespace api\models;

class ApiController extends \plugsystem\core\FrontendController {

    public $methods = array();

    public function info() {
        $config = new \api\config();
    }

    public function __construct($methods) {
        $this->methods = $methods;
        parent::__construct();
        \plugsystem\GlobalParams::set("isajax", true);
    }

    public function methods() {
        $config = new \api\config();
        $name = get_called_class();
        $name = str_replace("\\controllers\\frontend\\", "", $name);
        $name = strtolower($name);
        $name = str_replace($config->getName(), "", $name);
        $url = "http://" . $_SERVER['HTTP_HOST'] . "/" . $config->getRoute() . "/" . $name;
        $result = array();
        $methods = $this->methods;
        if (count($methods)) {
            foreach ($methods as $prefix => $val) {

                $prefix = str_replace("\\", "/", $prefix);

                $new_url = $url . $prefix;

                $arr = $val;
                $arr['url'] = $new_url;
                $result[] = $arr;
            }
        }

        return $result;
    }

}
