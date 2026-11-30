<?php

namespace admins;

use plugsystem\models\AbstractConfig;

class config extends AbstractConfig {

    public function __construct() {
        parent::__construct("admins", "admins", true);
        \content\models\DynamicTables::getConfig();
    }

}
