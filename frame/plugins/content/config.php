<?php

namespace content;

use plugsystem\models\AbstractConfig;

class config extends AbstractConfig {

    public function __construct() {
        parent::__construct("content", "content", true);
        $this->addEvent("\\content\\models\\TableConfig", "load_types", "event", "static");
        $this->addEvent("\\content\\models\\TableConfig", "load_types_block", "listTypes", "static");
        $this->addEvent('\\content\\models\\TableConfig', "admin_access", "getAdminAccess", "static");
        \content\models\DynamicTables::getConfig();
    }

}
