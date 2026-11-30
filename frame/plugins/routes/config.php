<?php

namespace routes;

use plugsystem\models\AbstractConfig;

class config extends AbstractConfig {

    public function __construct() {
        parent::__construct("routes", "routes", true);
        $this->addEvent("\\db\\AuthHelper", "before_init", "sync", "static");
        $this->addEvent('\\routes\\models\\RoutesModel', "admin_access", "getAdminAccess", "static");
        \content\models\DynamicTables::getConfig();
    }

}
