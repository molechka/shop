<?php

namespace user;

use plugsystem\models\AbstractConfig;

class config extends AbstractConfig {

    public function __construct() {
        parent::__construct("user", "user", true);
    }

}
