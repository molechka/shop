<?php

namespace content\fields;

use content\models\AbstractField;

class Content extends AbstractField {

    public function set() {
        $value = $this->value;
        return $value;
    }

    public function get() {
        return $this->render();
    }

    public function getFieldTitle() {

        return 'WisyWig редактор';
    }

    public function _raw_create_sql() {
        $result = '`' . $this->name . '` TEXT NULL';
        return $result;
    }

}
