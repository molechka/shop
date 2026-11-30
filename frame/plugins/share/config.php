<?php

namespace share;

use plugsystem\models\AbstractConfig;

class config extends AbstractConfig {

    public function __construct() {
        parent::__construct("share", "share", true);
        $params = \plugsystem\GlobalParams::params();
        if ($params['type'] == "backend") {
            models\ShareModel::setMenu();
        }
        $this->addEvent("\\share\\models\\ShareModel", "load_links_global", "loadLinks", "static");
        $this->addEvent('\\share\\models\\ShareModel', "admin_access", "getAdminAccess", "static");
    }

}
