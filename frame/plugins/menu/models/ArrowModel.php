<?php

namespace menu\models;

use db\SqlQuery;
use plugsystem\GlobalParams;
use plugsystem\models\NotifyModel;
use yii\db\Connection;
use Yii;
use yii\db\Query;

class ArrowModel {

    public static function up($menu_id, $id, $subid) {
        $menu = MenuModel::get($menu_id);

        $link = MenuModel::getLink($menu, $id, $subid);

        if (!is_array($link)) {

            return false;
        }
        $links = $menu['links'];

        if (is_numeric($subid)) {
            $links = $menu['links'][(int) $id]['childrens'];
        }
        $default = $link['sort'];
        $sort = $link['sort'];
        $need_sort = $link['sort'] - 1;
        $ischange = true;
        $ischange2 = true;
        if ($links > 0) {
            foreach ($links as $key => $link) {
                if (!is_null($need_sort) and $link['sort'] == $need_sort and $ischange == true) {
                    $ischange = false;

                    $link['sort'] = $default;
                    $need_sort = null;
                } else if (!is_null($sort) and $link['sort'] == $sort and $ischange2 == true) {
                    $link['sort'] = $link['sort'] - 1;
                    $sort = null;
                    $ischange2 = false;
                }

                $links[$key] = $link;
            }
        }



        usort($links, function ($item1, $item2) {
            return $item1['sort'] <=> $item2['sort'];
        });



        if (!is_numeric($subid)) {
            $menu['links'] = $links;
        } else {
            $menu['links'][(int) $id]['childrens'] = $links;
        }
        MenuModel::save($menu);
    }

    public static function down($menu_id, $id, $subid) {
        $menu = MenuModel::get($menu_id);

        $link = MenuModel::getLink($menu, $id, $subid);

        if (!is_array($link)) {

            return false;
        }
        $links = $menu['links'];

        if (is_numeric($subid)) {
            $links = $menu['links'][(int) $id]['childrens'];
        }
        $default = $link['sort'];
        $sort = $link['sort'];
        $need_sort = $link['sort'] + 1;
        $ischange = true;
        $ischange2 = true;
        if ($links > 0) {
            foreach ($links as $key => $link) {
                if (!is_null($need_sort) and $link['sort'] == $need_sort and $ischange == true) {
                    $ischange = false;

                    $link['sort'] = $default;

                    $need_sort = null;
                } else if (!is_null($sort) and $link['sort'] == $sort and $ischange2 == true) {
                    $link['sort'] = $link['sort'] + 1;
                    $sort = null;
                    $ischange2 = false;
                }

                $links[$key] = $link;
            }
        }




        usort($links, function ($item1, $item2) {
            return $item1['sort'] <=> $item2['sort'];
        });



        if (!is_numeric($subid)) {
            $menu['links'] = $links;
        } else {
            $menu['links'][(int) $id]['childrens'] = $links;
        }
        MenuModel::save($menu);
    }

}
