<?php

namespace plugcomponents;

use plugsystem\GlobalParams;
use plugsystem\models\ViewModel;
use Yii;
use yii\helpers\Url;

class PostValid {

    private $option = array();

    public function __construct($option = array()) {
        $this->option = $option;
        if (count($this->option) > 0 and isset($_POST)) {
            $_POST = $this->start($_POST);
        }
    }

    private function start($array) {


        if (isset($array) and is_array($array) and count($array) > 0) {
            foreach ($array as $key => $val) {
                if (is_array($val)) {
                    $array[$key] = $this->start($val);
                } else if (is_string($key)) {
                    $array[$key] = str_replace($this->option, "", $val);
                }
            }
        }

        return $array;
    }

}
