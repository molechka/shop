<?php

namespace mg\core;

use Yii;
use yii\db\Query;
use plugcomponents\Notify;
use db\SqlQuery;
use plugsystem\GlobalParams;

class FieldModel {

    public $obj;

    function __construct($value = "", $name, $options = array(), $type) {
        $class = "\\mg\\fields\\" . $type;
        $this->obj = new $class($value, $name, $options);
    }

    function setup() {
        $this->obj->setup();
    }

}
