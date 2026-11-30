<?php

namespace routes\models;

use content\models\SqlModel;
use plugsystem\GlobalParams;
use plugsystem\models\NotifyModel;
use yii\db\Query;
use Yii;
use Lazer\Classes\Database as Lazer;

class RoutesModel {

    public static function ajaxUpdate($route) {
        if (isset($route->id)) {
            return RoutesModel::doUpdate($route->id);
        } else {
            return RoutesModel::doAdd();
        }
    }

    static function getAdminAccess() {

        $admin_access = \plugsystem\GlobalParams::get("admin_access");
        if (!is_array($admin_access)) {
            $admin_access = array();
        }
        $admin_access['routes_all'] = array('name' => 'routes_all', "title" => "Весь раздел SEO ");
        $admin_access['routes_see'] = array('name' => 'routes_see', "title" => "Редактирование раздела SEO");

        $admin_access['routes_delete'] = array('name' => 'routes_delete', "title" => "Удаление ссылок в SEO");


        \plugsystem\GlobalParams::set("admin_access", $admin_access);
    }

    public static function get($url) {
        $result = parse_url($url);
        if (isset($result['path']) and ! isset($result['host'])) {
            $array_insert = \db\JsonQuery::insert("routes");
            $array_insert->id = 1;
            $array_insert->old_url = $url;
            $array_insert->new_url = $url;
            $array_insert->title = "";
            $array_insert->meta_keywords = "";
            $array_insert->meta_description = "";


            $result = \db\JsonQuery::get($url, "routes", "old_url");
            if (is_object($result)) {
                $array_insert = $result;
            } else {
                $array_insert->save();
            }
            return $array_insert;
        } else {
            return null;
        }
    }

    public static function replacenew($new_url) {
        $option = GlobalParams::params();
        $content_url = explode("?", $new_url);
        $clear_url = $content_url[0];

        if ($option['type'] == "frontend") {

            if (\languages\models\LanguageHelp::is()) {
                $language_arr = explode("/", $clear_url);
                if (isset($language_arr[0]) and isset($language_arr[1])
                        and isset($language_arr[2]) and strlen($language_arr[1]) > 1) {
                    $languages = \languages\models\LanguageHelp::getAll();
                    if (in_array($language_arr[1], $languages)) {
                        $need_language = $language_arr[1];
                        \languages\models\LanguageHelp::set($need_language);
                        $clear_url = str_replace("" . $need_language . "/", "", $clear_url);
                    }
                }
            }

            $routes = RoutesModel::getAll();



            if (is_array($routes) and count($routes)) {
                foreach ($routes as $arr) {
                    if ($arr['old_url'] != "/") {
                        if (isset($arr['old_url']) and isset($arr['new_url'])) {
                            if ($clear_url == $arr['new_url']) {
                                $clear_url = str_replace($arr['new_url'], $arr['old_url'], $clear_url);
                            }
                        }
                    }
                }
            }
        }

        $result_url = $clear_url;
        if (isset($content_url[1])) {
            $result_url = $result_url . "?" . $content_url[1];
        }


        return $result_url;
    }

    public static function replace($content, $newtoold = false) {
        $option = GlobalParams::params();

        if ($option['type'] == "frontend") {
            $routes = KleinModel::getAll();



            if (count($routes)) {
                foreach ($routes as $arr) {
                    if ($arr->old_url != "/") {
                        if (isset($arr->old_url) and isset($arr->new_url)) {
                            if ($newtoold) {
                                if ($content == $arr->new_url) {


                                    $content = str_replace($arr->new_url, $arr->old_url, $content);
                                }
                            } else {

                                $content = str_replace($arr->old_url . "'", $arr->new_url . "'", $content);
                                $content = str_replace($arr->old_url . '"', $arr->new_url . '"', $content);
                            }
                        }
                    }
                }
            }
        }

        return $content;
    }

    public static function getUrl() {
        $current_url = null;

        $query_string = GlobalParams::get("main_setting")['query_string'];


        $query_string = str_replace(".html", "", $query_string);

        $query_string = explode("?", $query_string);
        if (isset($query_string[0])) {
            $current_url = $query_string[0];
        }
        if (!is_null($current_url)) {
            $routes = RoutesModel::getAll();
            foreach ($routes as $route) {
                if ($route['old_url'] == $current_url) {
                    GlobalParams::setTitle($route['meta_title']);
                    GlobalParams::setDescription($route['meta_description']);
                    GlobalParams::setKeywords($route['meta_keywords']);
                }
            }
        }
    }

    public static function getAll() {
        $url_routes = GlobalParams::get("url_routes");
        if (is_null($url_routes)) {
            // $url_routes=SqlModel::all("routes");
            $url_routes = array();
        }
        GlobalParams::set("url_routes", $url_routes);
        return $url_routes;
    }

    public static function doUpdate($id_route) {
        $update = \db\JsonQuery::get((int) $id_route, "routes", "id");

        if (!is_object($update)) {
            return false;
        }

        if (isset($_POST['old_link']) and is_string($_POST['old_link'])) {
            $_POST['old_link'] = strtolower($_POST['old_link']);
            $old_link_parse = parse_url($_POST['old_link']);
            if (isset($old_link_parse['path'])) {
                if (!isset($old_link_parse['host'])) {
                    if (!RoutesModel::isExists($_POST['old_link'], "old_url")) {
                        $update->old_url = $_POST['old_link'];
                    }
                }
            }
        }
        if (isset($_POST['new_link']) and is_string($_POST['new_link'])) {
            $_POST['new_link'] = strtolower($_POST['new_link']);
            $new_link_parse = parse_url($_POST['new_link']);
            if (isset($new_link_parse['path'])) {
                if (!isset($new_link_parse['host'])) {
                    if (!RoutesModel::isExists($_POST['new_link'], "new_url")) {
                        $update->new_url = $_POST['new_link'];
                    }
                }
            }
        }
        if (isset($update->old_url) and $update->old_url == "/") {
            $update->new_url = "/";
        }

        if ((isset($_POST['meta_title']) and is_string($_POST['meta_title']) and strlen($_POST['meta_title']) > 0)) {
            $update->title = strip_tags($_POST['meta_title']);
        }
        if ((isset($_POST['meta_description']) and is_string($_POST['meta_description']) and strlen($_POST['meta_description']) > 0)) {
            $update->meta_description = strip_tags($_POST['meta_description']);
        }

        if ((isset($_POST['meta_keywords']) and is_string($_POST['meta_keywords']) and strlen($_POST['meta_keywords']) > 0)) {
            $update->meta_keywords = strip_tags($_POST['meta_keywords']);
        }

        $langs = array();
        if (isset($update->langs)) {
            $langs = json_decode($update->langs, true);
            if (!is_array($langs)) {
                $langs = array();
            }
        }
        if (\languages\models\LanguageHelp::is()) {
            $languages = \languages\models\LanguageHelp::getAll();
            if (count($languages)) {
                foreach ($languages as $lang) {

                    if ((isset($_POST['meta_title_' . $lang]) and is_string($_POST['meta_title_' . $lang]) and strlen($_POST['meta_title_' . $lang]) > 0)) {
                        $langs[$lang]['title'] = strip_tags($_POST['meta_title_' . $lang]);
                    }
                    if ((isset($_POST['meta_description_' . $lang]) and is_string($_POST['meta_description_' . $lang]) and strlen($_POST['meta_description_' . $lang]) > 0)) {
                        $langs[$lang]['meta_description'] = strip_tags($_POST['meta_description_' . $lang]);
                    }

                    if ((isset($_POST['meta_keywords_' . $lang]) and is_string($_POST['meta_keywords_' . $lang]) and strlen($_POST['meta_keywords_' . $lang]) > 0)) {
                        $langs[$lang]['meta_keywords'] = strip_tags($_POST['meta_keywords_' . $lang]);
                    }
                }
            }
        }

        $update->langs = json_encode($langs);
        $update->save();
        return true;
    }

    public static function doAdd() {
        if (!(isset($_POST['old_link']) and is_string($_POST['old_link']))) {
            NotifyModel::add("Поле старая ссылка не заполнено!");
            return false;
        }
        if (!(isset($_POST['new_link']) and is_string($_POST['new_link']))) {
            NotifyModel::add("Поле новая ссылка не заполнено!");
            return false;
        }
        $_POST['old_link'] = strtolower($_POST['old_link']);
        $old_link_parse = parse_url($_POST['old_link']);
        if (!isset($old_link_parse['path'])) {
            NotifyModel::add("В старой ссылке обязательно должен присутствовать путь");
            return false;
        }
        if (isset($old_link_parse['host'])) {
            NotifyModel::add("Ссылка должна быть относительной а не абсолютной! Правильное значение ссылки будет " . $old_link_parse['path']);
            return false;
        }
        if (RoutesModel::isExists($_POST['old_link'], "old_url")) {
            NotifyModel::add("Старая ссылка которую вы указали уже существует в Базе");
            return false;
        }

        $_POST['new_link'] = strtolower($_POST['new_link']);
        $new_link_parse = parse_url($_POST['new_link']);
        if (!isset($new_link_parse['path'])) {
            NotifyModel::add("В новой ссылке обязательно должен присутствовать путь");
            return false;
        }
        if (isset($new_link_parse['host'])) {
            NotifyModel::add("Ссылка должна быть относительной а не абсолютной! Правильное значение ссылки будет " . $new_link_parse['path']);
            return false;
        }
        if (RoutesModel::isExists($_POST['new_link'], "new_url")) {
            NotifyModel::add("Новая ссылка которую вы указали уже существует в Базе");
            return false;
        }
        if (!(isset($_POST['meta_title']) and is_string($_POST['meta_title']) and strlen($_POST['meta_title']) > 0)) {
            NotifyModel::add("Поле meta title обязательно для заполнения!");
            return false;
        }
        if (!(isset($_POST['meta_description']) and is_string($_POST['meta_description']) and strlen($_POST['meta_description']) > 0)) {
            NotifyModel::add("Поле meta description обязательно для заполнения!");
            return false;
        }

        if (!(isset($_POST['meta_keywords']) and is_string($_POST['meta_keywords']) and strlen($_POST['meta_keywords']) > 0)) {
            NotifyModel::add("Поле meta keywords обязательно для заполнения!");
            return false;
        }
        if ($_POST['old_link'] == "/") {
            $_POST['new_link'] = "/";
        }
        $array_insert = \db\JsonQuery::insert("routes");
        $array_insert->id = 1;
        $array_insert->old_url = $_POST['old_link'];
        $array_insert->new_url = $_POST['new_link'];
        $array_insert->title = strip_tags($_POST['meta_title']);
        $array_insert->meta_description = strip_tags($_POST['meta_description']);
        $array_insert->meta_keywords = strip_tags($_POST['meta_keywords']);
        $array_insert->save();
        // SqlModel::insert($array_insert, "routes");
        return true;
    }

    public static function isExists($value, $field) {
        $query = new Query;
        $table = \db\JsonQuery::get($value, "routes", $field);
        if (is_object($table)) {
            return true;
        } else {
            return false;
        }
    }

}
