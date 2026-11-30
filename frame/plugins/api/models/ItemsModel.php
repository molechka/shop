<?php

namespace api\models;

class ItemsModel {

    static function upload_photo() {
        $id_val = ParamModel::get("id");
        if (!(isset($id_val) and is_numeric($id_val) and (int) $id_val > 0)) {
            return \api\models\AnswerApi::err("/items/upload_photo/", "id", "id_not_filled", 'Поле ID товара  не заполнено');
        }


        $item = \shop\models\ItemModel::get($id_val, false, false);

        if (!(isset($item) and is_array($item))) {
            return \api\models\AnswerApi::err("/items/upload_photo/", "id", "item_with_id_not_found", 'Товар с ID ' . $id_val . " не найден!");
        }
        $photo = ParamModel::getFile('photo');
        if (is_null($photo)) {
            return \api\models\AnswerApi::err("/items/upload_photo/", "photo", "photo_is_empty", 'Файл изображения не был загружен');
        }

        $img_model = new \content\fields\File($photo, "photo");
        $photo_result = $img_model->set();
        if (!(isset($photo_result) and is_string($photo_result) and strlen($photo_result) > 0)) {
            return \api\models\AnswerApi::err("/items/upload_photo/", "photo", "photo_is_empty", 'Файл изображения не был загружен');
        }

        $web_path = $photo_result;
        $size = filesize(\plugsystem\GlobalParams::getDocumentRoot() . $web_path);

        if ($size > 1048576) {
            unlink(\plugsystem\GlobalParams::getDocumentRoot() . $web_path);
            return \api\models\AnswerApi::err("/items/upload_photo/", "photo", "photo_size_err", 'Размер файла должен быть не более 1 MB');
        }


        list($width, $height) = getimagesize(\plugsystem\GlobalParams::getDocumentRoot() . $web_path);
        if ($width > 500) {
            unlink(\plugsystem\GlobalParams::getDocumentRoot() . $web_path);
            return \api\models\AnswerApi::err("/items/upload_photo/", "photo", "photo_width_err", 'Ширина должна быть не более 500px');
        }
        if ($height > 700) {
            unlink(\plugsystem\GlobalParams::getDocumentRoot() . $web_path);
            return \api\models\AnswerApi::err("/items/upload_photo/", "photo", "photo_height_err", 'Высота должна быть не более 700px');
        }


        if (!(isset($item['image']) and is_string($item['image']) and strlen($item['image']) > 0)) {
            \db\SqlQuery::update("items", array('image' => $photo_result), array('last_id' => $item['last_id']));
        } else {
            $new_photo = array();
            $new_photo['file'] = $photo_result;
            $new_photo['type'] = 'items_' . $item['last_id'];
            \db\SqlQuery::insert($new_photo, 'elfinder_files');
        }

        return AnswerApi::ok("/items/update", 'Фотография для товара ' . $item['last_id'] . " успешно загружена!");
    }

    static function get() {
        $id_val = ParamModel::get("id");
        if (!(isset($id_val) and is_numeric($id_val) and (int) $id_val > 0)) {
            return \api\models\AnswerApi::err("/items/get/", "id", "id_not_filled", 'Поле ID товара  не заполнено');
        }

        $item = \shop\models\ItemModel::get($id_val, false);

        if (!(isset($item) and is_array($item))) {
            return \api\models\AnswerApi::err("/items/get/", "id", "item_with_id_not_found", 'Товар с ID ' . $id_val . " не найден!");
        }


        $new_item = array();
        $new_item['id'] = $item['last_id'];
        $new_item['name'] = $item['title'];
        $new_item['section'] = $item['category_title'];
        $new_item['description'] = $item['description'];
        $colors = array();
        if (isset($item['colors']) and is_array($item['colors']) and count($item['colors']) > 0) {
            foreach ($item['colors'] as $color) {
                $colors[] = $color['title'];
            }
        }
        $new_item['color'] = implode(",", $colors);
        $sizes = array();
        if (isset($item['sizes']) and is_array($item['sizes']) and count($item['sizes']) > 0) {
            foreach ($item['sizes'] as $size) {
                $sizes[] = $size['title'];
            }
        }

        $new_item['size'] = implode(",", $sizes);
        if (isset($item['price'])) {
            $new_item['price'] = (float) $item['price'];
        }
        $new_item['params'] = "";
        if (isset($item['image']) and is_string($item['image']) and strlen($item['image']) > 0) {
            $new_item['photo'] = \yii\helpers\Url::base(true) . $item['image'];
        }
        $photos = array();
        if (count($item['photos'])) {
            foreach ($item['photos'] as $photo) {
                $photos[] = \yii\helpers\Url::base(true) . $photo['file'];
            }
        }
        if (count($photos)) {
            $new_item['photos'] = $photos;
        }

        return AnswerApi::ok("/items/update", $new_item);
    }

    static function base64ToImage($imageData) {
        try {
            list($type, $imageData) = explode(';', $imageData);
            list(, $extension) = explode('/', $type);
            list(, $imageData) = explode(',', $imageData);
            if (isset($extension)) {
                $fileName = uniqid() . '.' . $extension;
                $imageData = base64_decode($imageData);
                $web_path = "/files/tmpfiles/blobs/" . $fileName;

                file_put_contents(\plugsystem\GlobalParams::getDocumentRoot() . $web_path, $imageData);
                $size = filesize(\plugsystem\GlobalParams::getDocumentRoot() . $web_path);

                if ($size > 1048576) {
                    unlink(\plugsystem\GlobalParams::getDocumentRoot() . $web_path);

                    return array('error' => 'Размер файла должен быть не более 1 MB');
                }


                list($width, $height) = getimagesize(\plugsystem\GlobalParams::getDocumentRoot() . $web_path);
                if ($width > 500) {
                    unlink(\plugsystem\GlobalParams::getDocumentRoot() . $web_path);
                    return array('error' => 'Ширина должна быть не более 500px');
                }
                if ($height > 700) {
                    unlink(\plugsystem\GlobalParams::getDocumentRoot() . $web_path);
                    return array('error' => 'Высота должна быть не более 700px');
                }


                return $web_path;
            } else {
                return null;
            }
        } catch (\Exception $e) {
            
        }
        return null;
    }

    static function select() {
        $sql_query = ParamModel::get("sql_query");
        $notalloved_ops = array('update', 'insert', 'delete', 'truncate');
        if (!(isset($sql_query) and is_string($sql_query) and strlen($sql_query) > 0)) {
            return \api\models\AnswerApi::err("/items/select/", "sql_query", "sql_query_not_filled", 'Поле sql_query не заполнено!');
        }
        $tmp_sql_query = strtolower($sql_query);
        foreach ($notalloved_ops as $op) {
            $tmp = str_replace($op, "", $tmp_sql_query);
            if ($tmp != $tmp_sql_query) {
                return \api\models\AnswerApi::err("/items/select/", "sql_query", "sql_query_denied_op", 'Операция ' . $op . " запрещена!");
            }
        }

        try {
            $connection = \Yii::$app->getDb();
            $command = $connection->createCommand($sql_query);

            $result = $command->queryAll();
            return AnswerApi::ok('/items/select', $result);
        } catch (\Exception $e) {
            return \api\models\AnswerApi::err("/items/select/", "sql_query", "sql_query_syntax_err", $e->getMessage());
        }
    }

    static function delete() {
        $id_val = ParamModel::get("id");
        if (!(isset($id_val) and is_numeric($id_val) and (int) $id_val > 0)) {
            return \api\models\AnswerApi::err("/items/delete/", "id", "id_not_filled", 'Поле ID товара  не заполнено');
        }
        $item = \db\SqlQuery::get(array('last_id' => (int) $id_val), "items");
        if (!(isset($item) and is_array($item))) {
            return \api\models\AnswerApi::err("/items/delete/", "id", "item_with_id_not_found", 'Товар с ID ' . $id_val . " не найден!");
        }
        \db\SqlQuery::delete("items", array("last_id" => $item['last_id']));

        return AnswerApi::ok("/items/delete", 'Товар с ID ' . $item['last_id'] . " успешно удален");
    }

    static function update() {
        $id_val = ParamModel::get("id");
        if (!(isset($id_val) and is_numeric($id_val) and (int) $id_val > 0)) {
            return \api\models\AnswerApi::err("/items/update/", "id", "id_not_filled", 'Поле ID товара  не заполнено');
        }

        $item = \db\SqlQuery::get(array('last_id' => (int) $id_val), "items");
        if (!(isset($item) and is_array($item))) {
            return \api\models\AnswerApi::err("/items/update/", "id", "item_with_id_not_found", 'Товар с ID ' . $id_val . " не найден!");
        }

        $name_val = ParamModel::get("name");
        $update = array();
        if ((isset($name_val) and is_string($name_val) and strlen($name_val) > 0)) {
            $update['title'] = $name_val;
        }

        $section_val = ParamModel::get("section");
        $category = null;
        if (isset($section_val) and is_string($section_val) and strlen($section_val) > 0) {
            $category = \db\SqlQuery::get(array('and', array("title" => $section_val), array('enable' => 1)), 'categorys');
        }

        if ((isset($category) and is_array($category))) {
            $update['category'] = $category['last_id'];
        }

        $description_val = ParamModel::get('description');
        if ((isset($description_val) and is_string($description_val) and strlen($description_val) > 0)) {
            $update['description'] = $description_val;
        }

        $color_val = ParamModel::get("color");
        $color = null;
        if (isset($color_val) and is_string($color_val) and strlen($color_val) > 0) {
            $color = \db\SqlQuery::get(array('and', array('enable' => 1), array('or', array('title' => $color_val), array('color' => $color_val))), 'colors');
        }

        if (isset($color) and is_array($color)) {
            \db\SqlQuery::delete("multiselect", array('and', array("from_table" => 'items'),
                array('data_table' => 'colors'), array('row_id' => $item['last_id'])));


            $color_insert = array();
            $color_insert['from_table'] = "items";
            $color_insert['data_table'] = "colors";
            $color_insert['value'] = $color['last_id'];
            $color_insert['row_id'] = $item['last_id'];
            \db\SqlQuery::insert($color_insert, 'multiselect');
        }


        $size_val = ParamModel::get("size");
        $sizes = null;
        if (isset($size_val) and is_string($size_val) and strlen($size_val) > 0) {
            $sizes = explode(",", $size_val);
        }
        $available_sizes = array();
        if (isset($sizes) and is_array($sizes) and count($sizes) > 0) {
            foreach ($sizes as $size) {

                $tmp_size = \db\SqlQuery::get(array("and", array("enable" => 1), array("title" => $size)), "sizes");
                if (is_array($tmp_size)) {
                    $available_sizes[] = $tmp_size;
                }
            }
        }

        $sizes = array();
        if (isset($available_sizes) and count($available_sizes) > 0) {
            \db\SqlQuery::delete("multiselect", array('and', array("from_table" => 'items'),
                array('data_table' => 'sizes'), array('row_id' => $item['last_id'])));
            foreach ($available_sizes as $size) {
                $sizes[] = $size['title'];

                $size_insert = array();
                $size_insert['from_table'] = "items";
                $size_insert['data_table'] = "sizes";
                $size_insert['value'] = $size['last_id'];
                $size_insert['row_id'] = $item['last_id'];
                \db\SqlQuery::insert($size_insert, 'multiselect');
            }
        }

        $price_val = ParamModel::get("price");
        $price_val = str_replace(",", ".", $price_val);
        $price = null;
        if (isset($price_val) and is_numeric($price_val)) {
            $price = (int) $price_val;
            $update['price'] = floatval($price_val);
        }

        $params = ParamModel::get("params");
        if (isset($params) and is_string($params) and strlen($params) > 0) {
            $update['params'] = $params;
        }

        $photo_val = ParamModel::get("photo");

        if (isset($photo_val)) {
            $photo_img = ItemsModel::base64ToImage($photo_val);
            if (isset($photo_img) and is_array($photo_img)) {
                return \api\models\AnswerApi::err("/items/update/", "photo", "photo_not_correct", $photo_img['error']);
            }
            if (!is_null($photo_img)) {
                if (!(isset($item['image']) and is_string($item['image']) and strlen($item['image']) > 0)) {
                    $update['image'] = $photo_img;
                } else {
                    $new_photo = array();
                    $new_photo['file'] = $photo_result;
                    $new_photo['type'] = 'items_' . $item['last_id'];
                    \db\SqlQuery::insert($new_photo, 'elfinder_files');
                }
            }
        }

        if (count($update) > 0) {
            \db\SqlQuery::update('items', $update, array('last_id' => $item['last_id']));
        }

        return AnswerApi::ok("/items/update", 'Товар обновлен!');
    }

    static function create() {
        $name_val = ParamModel::get("name");
        if (!(isset($name_val) and is_string($name_val) and strlen($name_val) > 0)) {
            return \api\models\AnswerApi::err("/items/create/", "name", "name_not_filled", 'Название товара не заполнено!');
        }

        $section_val = ParamModel::get("section");
        $category = null;
        if (isset($section_val) and is_string($section_val) and strlen($section_val) > 0) {
            $category = \db\SqlQuery::get(array('and', array("title" => $section_val), array('enable' => 1)), 'categorys');
        }

        if (!(isset($category) and is_array($category))) {
            return \api\models\AnswerApi::err("/items/create/", "section", "section_not_found", 'Категория не найдена!');
        }

        $description_val = ParamModel::get('description');
        if (!(isset($description_val) and is_string($description_val) and strlen($description_val) > 0)) {
            return \api\models\AnswerApi::err("/items/create/", "description", "description_not_filled", 'Описание товара не заполнено!');
        }
        $color_val = ParamModel::get("color");
        $color = null;
        if (isset($color_val) and is_string($color_val) and strlen($color_val) > 0) {
            $color = \db\SqlQuery::get(array('and', array('enable' => 1), array('or', array('title' => $color_val), array('color' => $color_val))), 'colors');
            if (!(isset($color) and is_array($color))) {
                return \api\models\AnswerApi::err("/items/create/", "color", "color_not_found", 'Цвет товара не найден!');
            }
        }
        $size_val = ParamModel::get("size");
        $sizes = null;
        if (isset($size_val) and is_string($size_val) and strlen($size_val) > 0) {
            $sizes = explode(",", $size_val);
        }
        $available_sizes = array();
        if (isset($sizes) and is_array($sizes) and count($sizes) > 0) {
            foreach ($sizes as $size) {

                $tmp_size = \db\SqlQuery::get(array("and", array("enable" => 1), array("title" => $size)), "sizes");
                if (is_array($tmp_size)) {
                    $available_sizes[] = $tmp_size;
                } else {
                    return \api\models\AnswerApi::err("/items/create/", "size", "size_not_found", 'Размер ' . $size . " не найден в справочнике");
                }
            }
        }
        $price_val = ParamModel::get("price");
        $price_val = str_replace(",", ".", $price_val);
        $price = null;
        if (isset($price_val) and is_numeric($price_val) and (int) $price_val > 0) {
            $price = (float) $price_val;
        }
        $params = ParamModel::get("params");

        $photo_val = ParamModel::get("photo");


        $insert_item = array();
        $insert_item['title'] = $name_val;
        $insert_item['category'] = $category['last_id'];
        $insert_item['description'] = $description_val;
        $insert_item['enable'] = 1;
        if (isset($params) and is_string($params)) {
            $insert_item['params'] = $params;
        }

        if (isset($price)) {

            $insert_item['price'] = floatval($price);
        }
        if (isset($photo_val)) {
            $photo_img = ItemsModel::base64ToImage($photo_val);
            if (isset($photo_img) and is_array($photo_img)) {
                return \api\models\AnswerApi::err("/items/create/", "photo", "photo_not_correct", $photo_img['error']);
            }
            if (!is_null($photo_img)) {

                $insert_item['image'] = $photo_img;
            }
        }
        $insert_item['last_id'] = \db\SqlQuery::insert($insert_item, 'items');

        if (isset($color) and is_array($color)) {
            $color_insert = array();
            $color_insert['from_table'] = "items";
            $color_insert['data_table'] = "colors";
            $color_insert['value'] = $color['last_id'];
            $color_insert['row_id'] = $insert_item['last_id'];
            \db\SqlQuery::insert($color_insert, 'multiselect');
        }
        $sizes = array();
        if (isset($available_sizes) and count($available_sizes) > 0) {
            foreach ($available_sizes as $size) {
                $sizes[] = $size['title'];

                $size_insert = array();
                $size_insert['from_table'] = "items";
                $size_insert['data_table'] = "sizes";
                $size_insert['value'] = $size['last_id'];
                $size_insert['row_id'] = $insert_item['last_id'];
                \db\SqlQuery::insert($size_insert, 'multiselect');
            }
        }

        $new_item = array();
        $new_item['id'] = $insert_item['last_id'];
        $new_item['name'] = $insert_item['title'];
        $new_item['section'] = $category['title'];
        $new_item['description'] = $insert_item['description'];


        if (count($sizes) > 0) {
            $new_item['size'] = implode(",", $sizes);
        }
        if (isset($color) and is_array($color)) {
            $new_item['color'] = $color['title'];
        }
        if (isset($price)) {
            $new_item['price'] = $insert_item['price'];
        }
        $new_item['params'] = "";
        if (isset($insert_item['params'])) {
            $new_item['params'] = $insert_item['params'];
        }
        if (isset($insert_item['image']) and is_string($insert_item['image']) and strlen($insert_item['image']) > 0) {
            $photo_url = \plugsystem\GlobalParams::getDocumentRoot() . "" . $insert_item['image'];

            $path = $photo_url;
            $type = pathinfo($path, PATHINFO_EXTENSION);
            $data = file_get_contents($path);
            $data_img = 'data:image/' . $type . ';base64,' . base64_encode($data);

            $new_item['photo'] = $data_img;
        }
        return AnswerApi::ok("/items/create", $new_item);
    }

    static function search() {
        $query_val = ParamModel::get("query");
        if (!(isset($query_val) and is_string($query_val) and strlen($query_val) > 0)) {
            return \api\models\AnswerApi::err("/items/search/", "query", "query_not_filled", 'Строка поиска не заполнена!');
        }
        $color = ParamModel::get("color");
        $size = ParamModel::get("size");
        $sizes = null;
        if (isset($size) and is_string($size) and strlen($size) > 0) {
            $sizes = explode(",", $size);
        }
        $price_from = ParamModel::get("price_from");
        $price_to = ParamModel::get("price_to");
        $param = ParamModel::get("param");

        $query = new \yii\db\Query();
        $query->select(array("items.*", "categorys.title as category_title"))->from("items");
        $query->innerJoin('categorys', "categorys.last_id = items.category and categorys.enable=1");
        $query->leftJoin("multiselect colors_multi", "colors_multi.from_table='items' and colors_multi.data_table='colors' and colors_multi.row_id=items.last_id ");
        $query->leftJoin("colors", "colors.last_id = colors_multi.value");
        $query->leftJoin("multiselect sizes_multi", "sizes_multi.from_table='items' and sizes_multi.data_table='sizes' and sizes_multi.row_id=items.last_id ");
        $query->leftJoin("sizes", "sizes.last_id = sizes_multi.value");
        $query->orderBy(array("items.sort" => SORT_ASC));
        $query->groupBy(array("items.last_id"));

        $where = array('and', array("items.enable" => 1));
        $where[] = array("like", "items.title", strip_tags($query_val));
        if (isset($color) and is_string($color) and strlen($color) > 0) {
            $where_color = array('or');
            $where_color[] = array("colors.title" => $color);
            $where_color[] = array("colors.color" => $color);
            $where[] = $where_color;
        }
        if (isset($sizes) and is_array($sizes) and count($sizes) > 0) {
            $where_sizes = array('and');
            foreach ($sizes as $size) {
                $where_sizes[] = array("sizes.title" => $size);
            }
            $where[] = $where_sizes;
        }
        if (isset($price_from) and is_numeric($price_from)) {
            $where[] = array(">=", "items.price", $price_from);
        }
        if (isset($price_to) and is_numeric($price_to)) {
            $where[] = array("<=", "items.price", $price_to);
        }
        if (isset($param) and is_string($param) and strlen($param)) {
            $where[] = array("like", "items.params", strip_tags($param));
        }
        $query->where($where);

        $rows = $query->all();
        $result = array();
        if (count($rows) > 10) {
            $result = array();
            foreach ($rows as $row) {
                $result[] = array("last_id" => $row['last_id'], "title" => $row['title']);
            }
        } else {
            if (count($rows) > 0) {
                $sizes_field = new \content\fields\Multiselect("", "sizes", array('table' => "sizes", 'pk' => 'last_id', 'title' => 'title'), false, "", "", "items");
                $rows = $sizes_field->parse($rows);
                $colors_field = new \content\fields\Multiselect("", "colors", array('table' => "colors", 'pk' => 'last_id', 'title' => 'title'), false, "", "", "items");
                $rows = $colors_field->parse($rows);

                $result = array();
                foreach ($rows as $row) {
                    $new_item = array();
                    $new_item['id'] = $row['last_id'];
                    $new_item['name'] = $row['title'];
                    $new_item['section'] = $row['category_title'];
                    $new_item['description'] = $row['description'];
                    $colors = array();
                    if (isset($row['colors']) and is_array($row['colors']) and count($row['colors']) > 0) {
                        foreach ($row['colors'] as $color) {
                            $colors[] = $color['title'];
                        }
                    }
                    $new_item['color'] = implode(",", $colors);
                    $sizes = array();
                    if (isset($row['sizes']) and is_array($row['sizes']) and count($row['sizes']) > 0) {
                        foreach ($row['sizes'] as $size) {
                            $sizes[] = $size['title'];
                        }
                    }

                    $new_item['size'] = implode(",", $sizes);
                    $new_item['price'] = (float) $row['price'];
                    $new_item['params'] = "";
                    if (isset($row['params'])) {
                        $new_item['params'] = $row['params'];
                    }

                    if (isset($row['image']) and is_string($row['image']) and strlen($row['image']) > 0) {
                        $photo_url = \plugsystem\GlobalParams::getDocumentRoot() . "" . $row['image'];

                        $path = $photo_url;
                        $type = pathinfo($path, PATHINFO_EXTENSION);
                        $data = file_get_contents($path);
                        $data_img = 'data:image/' . $type . ';base64,' . base64_encode($data);

                        $new_item['photo'] = $data_img;
                    }
                    $result[] = $new_item;
                }
            }
        }
        return AnswerApi::ok("/items/search", $result);
    }

}
