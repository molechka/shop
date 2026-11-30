<?php

namespace setup;

use plugsystem\models\AbstractConfig;

class config extends AbstractConfig {

    public function __construct() {
        parent::__construct("setup", "setup", true);
        $this->addEvent('\\setup\\models\\SetupModel', "admin_access", "getAdminAccess", "static");
        \content\models\DynamicTables::getConfig();
    }

}
