<?php

namespace content\fields;

use content\models\SqlModel;
use content\models\AbstractField;
use yii\db\Query;
use Yii;

class Tags extends AbstractField {

    public function set() {
        $value = strtolower(strip_tags($this->value));
        $tags = mb_split(",", $value);
        foreach ($tags as $tag) {
            $query = new Query();
            if (strlen($tag) > 1) {
                $count = $query->from($this->option("table"))->where([$this->option("table") . '.' . $this->option("tag") => $tag])->count();
                if ($count == 0) {
                    $array = array();
                    $array['enable'] = 1;
                    $array['tag'] = $tag;
                    // $array['count'] = 1;
                    SqlModel::insert($array, $this->option("table"));
                } else {
//                    $count = $query->from("blog_posts")->where(['LIKE', 'blog_posts.tags', $tag])->count();
//                    Yii::$app->db->createCommand()->update('tags', ['count' => $count], 'tag="' . $tag . '"')->execute();
                }
            }
        }
        return $value;
    }

    public function getConfigOptions() {

        return array('table' => array('type' => 'text', 'title' => 'Имя таблицы'), 'tag' => array('type' => 'text', 'title' => 'Название поля тэг'),);
    }

    public function getFieldTitle() {

        return 'Поле для тэгов';
    }

    public function get() {
        return $this->render();
    }

    public function _raw_create_sql() {
        $result = '`' . $this->value . '` VARCHAR(200) NULL';
        return $result;
    }

}
