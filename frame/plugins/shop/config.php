<?php

namespace shop;

use plugsystem\models\AbstractConfig;

class config extends AbstractConfig {

    public function __construct() {
        parent::__construct("shop", "shop", true);
    }

}
