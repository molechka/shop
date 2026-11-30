<?php

namespace soap;

use plugsystem\models\AbstractConfig;

class config extends AbstractConfig {

    public function __construct() {
        parent::__construct("soap", "soap", true);
    }

}
