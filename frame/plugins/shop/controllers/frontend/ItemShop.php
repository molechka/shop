<?php

namespace shop\controllers\frontend;

use plugsystem\GlobalParams;

class ItemShop extends \plugsystem\core\FrontendController {

    public function actionIndex($item_id) {
        $item = \shop\models\ItemModel::get($item_id);
        if (isset($item) and is_array($item)) {

            $data = array();
            $data['item'] = $item;
            $data['last_views'] = \shop\models\LastViewsModel::all();
            \shop\models\LastViewsModel::add($item_id);
            return $this->render("item", $data);
        }
    }

}
