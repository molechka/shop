<?php

/**
 * Copyright (C) 2013-2018
 * Piotr Olaszewski <piotroo89@gmail.com>
 *
 * Permission is hereby granted, free of charge, to any person obtaining a copy
 * of this software and associated documentation files (the "Software"), to deal
 * in the Software without restriction, including without limitation the rights
 * to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
 * copies of the Software, and to permit persons to whom the Software is
 * furnished to do so, subject to the following conditions:
 *
 * The above copyright notice and this permission notice shall be included in
 * all copies or substantial portions of the Software.
 *
 * THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
 * IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
 * FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
 * AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
 * LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
 * OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
 * SOFTWARE.
 */
use Ouzo\Utilities\Arrays;
use Ouzo\Utilities\Functions;

/**
 * ExampleService
 *
 * @author Piotr Olaszewski <piotroo89@gmail.com>
 */
class Service {

    private $clientId = null;

    public function delete($id) {
        $error = new stdClass();
        $error->error = "";
        $error->message = "";
        $error->iserror = 0;

        $id_val = $id;
        if (!(isset($id_val) and is_numeric($id_val) and (int) $id_val > 0)) {
            $error->iserror = 1;
            $error->error = 'Поле ID товара  не заполнено';
            return $error;
        }
        $item = \db\SqlQuery::get(array('last_id' => (int) $id_val), "items");
        if (!(isset($item) and is_array($item))) {

            $error->iserror = 1;
            $error->error = 'Товар с ID ' . $id_val . " не найден!";
            return $error;
        }
        \db\SqlQuery::delete("items", array("last_id" => $item['last_id']));

        $error->message = 'Товар с ID ' . $item['last_id'] . " успешно удален";
        return $error;
    }

    public function update($id, $name, $section, $description, $color, $size, $price, $params, $photo) {
        $price = str_replace(",", ".", $price);
        $error = new stdClass();
        $error->error = "";
        $error->message = "";
        $error->iserror = 0;


        $id_val = $id;
        if (!(isset($id_val) and is_numeric($id_val) and (int) $id_val > 0)) {

            $error->iserror = 1;
            $error->error = 'Поле ID товара  не заполнено';

            return $error;
        }

        $item = \db\SqlQuery::get(array('last_id' => (int) $id_val), "items");
        if (!(isset($item) and is_array($item))) {

            $error->iserror = 1;
            $error->error = 'Товар с ID ' . $id_val . " не найден!";

            return $error;
        }

        $name_val = $name;
        $update = array();
        if ((isset($name_val) and is_string($name_val) and strlen($name_val) > 0)) {
            $update['title'] = $name_val;
        }

        $section_val = $section;
        $category = null;
        if (isset($section_val) and is_string($section_val) and strlen($section_val) > 0) {
            $category = \db\SqlQuery::get(array('and', array("title" => $section_val), array('enable' => 1)), 'categorys');
        }

        if ((isset($category) and is_array($category))) {
            $update['category'] = $category['last_id'];
        }

        $description_val = $description;
        if ((isset($description_val) and is_string($description_val) and strlen($description_val) > 0)) {
            $update['description'] = $description_val;
        }

        $color_val = $color;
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


        $size_val = $size;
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

        $price_val = $price;
        $price = null;
        if (isset($price_val) and is_numeric($price_val)) {
            $price = (int) $price_val;
            $update['price'] = floatval($price_val);
        }


        if (isset($params) and is_string($params) and strlen($params) > 0) {
            $update['params'] = $params;
        }

        $photo_val = $photo;

        if (isset($photo_val)) {
            $photo_img = \api\models\ItemsModel::base64ToImage($photo_val);
            if (isset($photo_img) and is_array($photo_img)) {

                $error->iserror = 1;
                $error->error = $photo_img['error'];

                return $error;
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

        $error->message = 'Товар обновлен!';
        return $error;
    }

    public function select($sql_query) {
        $error = new stdClass();
        $error->error = "";
        $error->iserror = 0;
        $error->results_query = array();
        $notalloved_ops = array('update', 'insert', 'delete', 'truncate');
        if (!(isset($sql_query) and is_string($sql_query) and strlen($sql_query) > 0)) {
            $error->iserror = 1;
            $error->error = 'Поле sql_query не заполнено!';

            return $error;
        }
        $tmp_sql_query = strtolower($sql_query);
        foreach ($notalloved_ops as $op) {
            $tmp = str_replace($op, "", $tmp_sql_query);
            if ($tmp != $tmp_sql_query) {

                $error->iserror = 1;
                $error->error = 'Операция ' . $op . " запрещена!";

                return $error;
            }
        }

        try {
            $connection = \Yii::$app->getDb();
            $command = $connection->createCommand($sql_query);

            $result = $command->queryAll();
            $error->results_query = $result;
            return $error;
        } catch (\Exception $e) {

            $error->iserror = 1;
            $error->error = $e->getMessage();

            return $error;
        }
    }

    public function get($id) {
        $item_return = new stdClass();
        $item_return->id = null;
        $item_return->name = null;
        $item_return->section = null;
        $item_return->description = null;
        $item_return->color = null;
        $item_return->size = null;
        $item_return->price = null;
        $item_return->params = null;
        $item_return->photo = null;
        $item_return->photos = null;

        $error = new stdClass();
        $error->error = "";
        $error->iserror = 0;
        $error->result_item = $item_return;

        $id_val = $id;
        if (!(isset($id_val) and is_numeric($id_val) and (int) $id_val > 0)) {
            $error->iserror = 1;
            $error->error = 'Поле ID товара  не заполнено';
            return $error;
        }

        $item = \shop\models\ItemModel::get($id_val, false);

        if (!(isset($item) and is_array($item))) {

            $error->iserror = 1;
            $error->error = 'Товар с ID ' . $id_val . " не найден!";
            return $error;
        }



        $error->result_item->id = $item['last_id'];
        $error->result_item->name = $item['title'];
        $error->result_item->section = $item['category_title'];
        $error->result_item->description = $item['description'];
        $colors = array();
        if (isset($item['colors']) and is_array($item['colors']) and count($item['colors']) > 0) {
            foreach ($item['colors'] as $color) {
                $colors[] = $color['title'];
            }
        }
        $error->result_item->color = implode(",", $colors);
        $sizes = array();
        if (isset($item['sizes']) and is_array($item['sizes']) and count($item['sizes']) > 0) {
            foreach ($item['sizes'] as $size) {
                $sizes[] = $size['title'];
            }
        }

        $error->result_item->size = implode(",", $sizes);
        if (isset($item['price'])) {
            $error->result_item->price = $item['price'];
        }
        $error->result_item->params = "";
        if (isset($item['image']) and is_string($item['image']) and strlen($item['image']) > 0) {
            $error->result_item->photo = \yii\helpers\Url::base(true) . $item['image'];
        }
        $photos = array();
        if (count($item['photos'])) {
            foreach ($item['photos'] as $photo) {
                $photos[] = \yii\helpers\Url::base(true) . $photo['file'];
            }
        }
        if (count($photos)) {
            $error->result_item->photos = $photos;
        }


        return $error;
    }

    public function create($name, $section, $description, $color, $size, $price, $params, $photo) {
        $price = str_replace(",", ".", $price);


        $item_return = new stdClass();
        $item_return->id = null;
        $item_return->name = null;
        $item_return->section = null;
        $item_return->description = null;
        $item_return->color = null;
        $item_return->size = null;
        $item_return->price = null;
        $item_return->params = null;
        $item_return->photo = null;

        $error = new stdClass();
        $error->error = "";
        $error->iserror = 0;
        $error->new_item = $item_return;


        $name_val = $name;
        if (!(isset($name_val) and is_string($name_val) and strlen($name_val) > 0)) {
            $error->iserror = 1;
            $error->error = 'Название товара не заполнено!';
            return $error;
        }

        $section_val = $section;
        $category = null;
        if (isset($section_val) and is_string($section_val) and strlen($section_val) > 0) {
            $category = \db\SqlQuery::get(array('and', array("title" => $section_val), array('enable' => 1)), 'categorys');
        }

        if (!(isset($category) and is_array($category))) {

            $error->iserror = 1;
            $error->error = 'Категория не найдена!';
            return $error;
        }

        $description_val = $description;
        if (!(isset($description_val) and is_string($description_val) and strlen($description_val) > 0)) {
            $error->iserror = 1;
            $error->error = 'Описание товара не заполнено!';
            return $error;
        }
        $color_val = $color;
        $color = null;
        if (isset($color_val) and is_string($color_val) and strlen($color_val) > 0) {
            $color = \db\SqlQuery::get(array('and', array('enable' => 1), array('or', array('title' => $color_val), array('color' => $color_val))), 'colors');
            if (!(isset($color) and is_array($color))) {

                $error->iserror = 1;
                $error->error = 'Цвет товара не найден!';
                return $error;
            }
        }
        $size_val = $size;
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
                    $error->iserror = 1;
                    $error->error = 'Размер ' . $size . " не найден в справочнике";
                    return $error;
                }
            }
        }
        $price_val = $price;

        $price = null;
        if (isset($price_val) and is_numeric($price_val)) {
            $price = floatval($price_val);
        }
        $params = $params;

        $photo_val = $photo;


        $insert_item = array();
        $insert_item['title'] = $name_val;
        $insert_item['category'] = $category['last_id'];
        $insert_item['description'] = $description_val;
        $insert_item['enable'] = 1;
        if (isset($params) and is_string($params)) {
            $insert_item['params'] = $params;
        }

        if (isset($price)) {
            $insert_item['price'] = (float) $price;
        }
        if (isset($photo_val)) {
            $photo_img = \api\models\ItemsModel::base64ToImage($photo_val);
            if (isset($photo_img) and is_array($photo_img)) {

                $error->iserror = 1;
                $error->error = $photo_img['error'];

                return $error;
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


        $error->new_item->id = $insert_item['last_id'];
        $error->new_item->name = $insert_item['title'];
        $error->new_item->section = $category['title'];
        $error->new_item->description = $insert_item['description'];


        if (count($sizes) > 0) {
            $error->new_item->size = implode(",", $sizes);
        }
        if (isset($color) and is_array($color)) {
            $error->new_item->color = $color['title'];
        }
        if (isset($price)) {
            $error->new_item->price = $insert_item['price'];
        }

        if (isset($insert_item['params'])) {
            $error->new_item->params = $insert_item['params'];
        }
        if (isset($insert_item['image']) and is_string($insert_item['image']) and strlen($insert_item['image']) > 0) {
            $photo_url = \plugsystem\GlobalParams::getDocumentRoot() . "" . $insert_item['image'];

            $path = $photo_url;
            $type = pathinfo($path, PATHINFO_EXTENSION);
            $data = file_get_contents($path);
            $data_img = 'data:image/' . $type . ';base64,' . base64_encode($data);

            $error->new_item->photo = $data_img;
        }


        return $error;
    }

    public function search($query, $color, $size, $price_from, $price_to, $param) {
        $error = new stdClass();
        $error->error = "";
        $error->iserror = 0;
        $error->results = array();

        $query_val = $query;
        if (!(isset($query_val) and is_string($query_val) and strlen($query_val) > 0)) {
            $error->iserror = 1;
            $error->error = 'Строка поиска не заполнена!';
            return $error;
        }


        $sizes = null;
        if (isset($size) and is_string($size) and strlen($size) > 0) {
            $sizes = explode(",", $size);
        }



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
                $new_item = new stdClass();
                $new_item->id = $row['last_id'];
                $new_item->name = $row['title'];
                $new_item->section = null;
                $new_item->description = null;
                $new_item->color = null;
                $new_item->size = null;
                $new_item->price = null;
                $new_item->params = null;
                $new_item->photo = null;



                $result[] = $new_item;
            }
        } else {
            if (count($rows) > 0) {
                $sizes_field = new \content\fields\Multiselect("", "sizes", array('table' => "sizes", 'pk' => 'last_id', 'title' => 'title'), false, "", "", "items");
                $rows = $sizes_field->parse($rows);
                $colors_field = new \content\fields\Multiselect("", "colors", array('table' => "colors", 'pk' => 'last_id', 'title' => 'title'), false, "", "", "items");
                $rows = $colors_field->parse($rows);

                $result = array();
                foreach ($rows as $row) {
                    $new_item = new stdClass();
                    $new_item->id = $row['last_id'];
                    $new_item->name = $row['title'];
                    $new_item->section = $row['category_title'];
                    $new_item->description = $row['description'];
                    $new_item->color = null;
                    $new_item->size = null;
                    $new_item->price = null;
                    $new_item->params = null;
                    $new_item->photo = null;


                    $colors = array();
                    if (isset($row['colors']) and is_array($row['colors']) and count($row['colors']) > 0) {
                        foreach ($row['colors'] as $color) {
                            $colors[] = $color['title'];
                        }
                    }
                    $new_item->color = implode(",", $colors);
                    $sizes = array();
                    if (isset($row['sizes']) and is_array($row['sizes']) and count($row['sizes']) > 0) {
                        foreach ($row['sizes'] as $size) {
                            $sizes[] = $size['title'];
                        }
                    }

                    $new_item->size = implode(",", $sizes);
                    $new_item->price = $row['price'];
                    $new_item->params = "";
                    if (isset($row['params'])) {
                        $new_item->params = $row['params'];
                    }

                    if (isset($row['image']) and is_string($row['image']) and strlen($row['image']) > 0) {
                        $photo_url = \plugsystem\GlobalParams::getDocumentRoot() . "" . $row['image'];

                        $path = $photo_url;
                        $type = pathinfo($path, PATHINFO_EXTENSION);
                        $data = file_get_contents($path);
                        $data_img = 'data:image/' . $type . ';base64,' . base64_encode($data);

                        $new_item->photo = $data_img;
                    }
                    $result[] = $new_item;
                }
            }
        }

        $error->results = $result;
        return $error;
    }

}
