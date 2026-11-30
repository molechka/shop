<?php

namespace shop\models;

class ShopModel {

    static function getItems($limit = 12, $category = null) {

        $get_vars = \yii::$app->request->get();
        $paginator = new \plugcomponents\Paginator();
        $offset = $paginator->get();

        $query = new \yii\db\Query();
        $query->select(array("items.*", "categorys.title as category_title"))->from("items");
        $query->innerJoin('categorys', "categorys.last_id = items.category and categorys.enable=1");
        $query->leftJoin("multiselect colors", "colors.from_table='items' and colors.data_table='colors' and colors.row_id=items.last_id ");
        $query->leftJoin("multiselect sizes", "sizes.from_table='items' and sizes.data_table='sizes' and sizes.row_id=items.last_id ");

        $where_one = array("items.enable" => 1);
        $where = array('and');

        if (isset($get_vars['q']) and is_string($get_vars['q']) and strlen($get_vars['q']) > 0) {
            $where_q = array('or');
            $where_q[] = array("like", "items.title", strip_tags($get_vars['q']));
            $where_q[] = array("like", "items.params", strip_tags($get_vars['q']));
            $where[] = $where_q;
        }

        if (isset($category) and is_array($category)) {
            $where[] = array("items.category" => $category['last_id']);
        }
        if (isset($get_vars['colors']) and is_array($get_vars['colors']) and count($get_vars['colors'])) {
            $where_color = array('or');
            foreach ($get_vars['colors'] as $color) {
                $where_color[] = array("colors.value" => (int) $color);
            }
            $where[] = $where_color;
        }

        if (isset($get_vars['sizes']) and is_array($get_vars['sizes']) and count($get_vars['sizes'])) {
            $where_size = array('or');
            foreach ($get_vars['sizes'] as $color) {
                $where_size[] = array("sizes.value" => (int) $color);
            }
            $where[] = $where_size;
        }
        if (isset($get_vars['price_from']) and is_numeric($get_vars['price_from'])) {
            $where[] = array(">=", "items.price", $get_vars['price_from']);
        }
        if (isset($get_vars['price_to']) and is_numeric($get_vars['price_to'])) {
            $where[] = array("<=", "items.price", $get_vars['price_to']);
        }

        if (count($where) < 2) {
            $where = $where_one;
        } else {
            $where[] = array("items.enable" => 1);
        }
        $query->where($where);
        $query->orderBy(array("items.sort" => SORT_ASC));
        $query->groupBy(array("items.last_id"));
        $data = array();
        $data['count'] = $query->count();
        $query->limit($limit);
        $query->offset($offset);
        $data['rows'] = $query->all();
        $data['categorys'] = CategoryModel::getAll();
        $data['colors'] = ColorModel::getAll();
        $data['sizes'] = SizeModel::getAll();
        $data['pages'] = $paginator->show($data['count'], $offset, $limit);
        $data['get_vars'] = $get_vars;
        if (isset($category) and is_array($category)) {
            $data['category'] = $category;
        }

        if (count($data['rows']) > 0) {
            foreach ($data['rows'] as $key => $row) {
                if (!(isset($row['image']) and is_string($row['image']) and strlen($row['image']) > 0)) {
                    $row['image'] = "https://via.placeholder.com/300x300";
                }

                $data['rows'][$key] = $row;
            }
        }


        return $data;
    }

}
