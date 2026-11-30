<?php

namespace shop\controllers\frontend;

use plugsystem\GlobalParams;

class Shop extends \plugsystem\core\FrontendController {

    public function actionIndex($category_id = 0) {
        $category = null;

        if (isset($category_id) and (int) $category_id > 0) {
            $category = \db\SqlQuery::get(array("and", array("enable" => 1), array("last_id" => (int) $category_id)), "categorys");
        }

        $data = \shop\models\ShopModel::getItems(12, $category);

        return $this->render("list", $data);
    }

    function actionT() {
        $photo_url = \plugsystem\GlobalParams::getDocumentRoot() . "/files/tmpfiles/avatar_big.jpg";
        var_dump(getimagesize($photo_url));
        exit;
    }

    function actionBlob() {
        $photo_url = \plugsystem\GlobalParams::getDocumentRoot() . "/files/tmpfiles/avatar_big.jpg";

        $path = $photo_url;
        $type = pathinfo($path, PATHINFO_EXTENSION);
        $data = file_get_contents($path);
        $data_img = 'data:image/' . $type . ';base64,' . base64_encode($data);
        echo $data_img;
        exit;
    }

}
