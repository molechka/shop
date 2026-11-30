<?php

namespace mailer;

use plugsystem\models\AbstractConfig;

class config extends AbstractConfig {

    public function __construct() {
        parent::__construct("mailer", "mailer", true);
        $this->addEvent('\\mailer\\models\\MailerModel', "admin_access", "getAdminAccess", "static");
        \content\models\DynamicTables::getConfig();
    }

}
