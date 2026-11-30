<?php

namespace api;

use plugsystem\models\AbstractConfig;

class config extends AbstractConfig {

    public function __construct() {
        parent::__construct("api", "api", true);
    }

}
