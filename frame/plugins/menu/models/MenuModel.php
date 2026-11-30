<?php

namespace menu\models;

use Yii;
use Lazer\Classes\Database as Lazer;
use plugsystem\GlobalParams;

class MenuModel {

    static function url() {
        $tmp_url = $_SERVER['REQUEST_URI'];
        $tmp_url = explode("?", $tmp_url);

        $url = $tmp_url[0];
        $url = MenuModel::replace($url, true);
        return $url;
    }

    static function replace($url, $newtoold = true) {
        if ($newtoold) {
            $tmp = \db\JsonQuery::get($url, "routes", "new_url");
            if (is_object($tmp)) {
                $url = $tmp->old_url;
            }
        } else {
            $tmp = \db\JsonQuery::get($url, "routes", "old_url");
            if (is_object($tmp)) {
                $url = $tmp->new_url;
            }
        }
        return $url;
    }

    static function runMenu($id, $postfix = "") {
        $params = GlobalParams::params();


        $menu = \db\JsonQuery::get((int) $id, "menus");
        $result = array();
        $url = MenuModel::url();
        $controller = new \menu\controllers\frontend\Menu();
        $all = array();
        if (is_object($menu)) {
            $all[] = $menu;
        }

        $languages = array();
        $current = "null";
        if (\languages\models\LanguageHelp::is()) {
            $current = \languages\models\LanguageHelp::get();
            $languages = \languages\models\LanguageHelp::getAll();
        }
        if (count($all)) {
            foreach ($all as $menu) {
                $links_tmp = json_decode($menu->links, true);
                $links = array();
                $id = $menu->id;
                if (count($links_tmp)) {
                    foreach ($links_tmp as $link) {

                        $tmp = array();
                        $tmp['link'] = $link['link'];
                        $tmp['old_link'] = $tmp['link'];
                        $tmp['link'] = MenuModel::replace($tmp['link'], false);
                        $tmp['target'] = $link['target'];
                        $tmp['title'] = $link['title'];
                        $tmp['language'] = "null";
                        if (isset($link['language'])) {
                            $tmp['language'] = $link['language'];
                        }
                        $tmp['choose'] = false;
                        $tmp['children_choose'] = false;
                        if ($url == $tmp['old_link']) {
                            $tmp['choose'] = true;
                        }

                        if (isset($link['childrens']) and count($link['childrens']) > 0) {
                            $tmp['childrens'] = array();
                            foreach ($link['childrens'] as $sublink) {
                                $tmp2 = array();
                                $tmp2['link'] = $sublink['link'];
                                $tmp2['old_link'] = $tmp2['link'];
                                $tmp2['choose'] = false;
                                $tmp2['link'] = MenuModel::replace($tmp2['link'], false);
                                $tmp2['language'] = "null";
                                $tmp2['target'] = $sublink['target'];
                                if (isset($sublink['language'])) {
                                    $tmp2['language'] = $sublink['language'];
                                }
                                $tmp2['title'] = $sublink['title'];
                                $tmp2['choose'] = false;
                                if ($url == $tmp2['old_link']) {
                                    $tmp2['choose'] = true;
                                    $tmp['children_choose'] = true;
                                }
                                $cansubroot = false;
                                if (count($languages) > 0) {
                                    if (isset($tmp2['language']) and in_array($tmp2['language'], $languages)) {
                                        if ($tmp2['language'] == $current) {
                                            $cansubroot = true;
                                        }
                                    } else {
                                        $cansubroot = true;
                                    }
                                } else {
                                    $cansubroot = true;
                                }
                                if ($cansubroot) {
                                    $tmp['childrens'][] = $tmp2;
                                }
                            }
                        }
                        $canroot = false;
                        if (count($languages) > 0) {
                            if (isset($tmp['language']) and in_array($tmp['language'], $languages)) {
                                if ($tmp['language'] == $current) {
                                    $canroot = true;
                                }
                            } else {
                                $canroot = true;
                            }
                        } else {
                            $canroot = true;
                        }
                        if ($canroot) {
                            $links[] = $tmp;
                        }
                    }
                }
                $result[] = array('id' => $id, 'links' => $links, 'status' => $menu->status);
            }
        }


        if (count($result)) {
            foreach ($result as $arr) {
                $html = "";
                if ($arr['status'] == 1) {
                    $data = array();
                    $data['links'] = $arr['links'];
                    $file = "menu" . $arr['id'];
                    if (file_exists(\plugsystem\GlobalParams::getDocumentRoot() . "/themefrontend/plugin/menu/menu" . $id . $postfix . ".php")) {
                        $file = "menu" . $id . $postfix;
                    }

                    $html = $controller->render($file, $data);
                }
                return $html;
            }
        }
    }

    static function event() {
        $params = GlobalParams::params();
        if ($params['type'] == "backend") {
            return false;
        }
        $render = GlobalParams::get("result_render");
        $all = \db\JsonQuery::all("menus");
        $result = array();
        $url = MenuModel::url();
        $controller = new \menu\controllers\frontend\Menu();

        $languages = array();
        $current = "null";
        if (\languages\models\LanguageHelp::is()) {
            $current = \languages\models\LanguageHelp::get();
            $languages = \languages\models\LanguageHelp::getAll();
        }

        if (count($all)) {
            foreach ($all as $menu) {
                $links_tmp = json_decode($menu->links, true);
                $links = array();
                $id = $menu->id;
                if (count($links_tmp)) {
                    foreach ($links_tmp as $link) {

                        $tmp = array();
                        $tmp['link'] = $link['link'];
                        $tmp['old_link'] = $tmp['link'];
                        $tmp['link'] = MenuModel::replace($tmp['link'], false);
                        $tmp['target'] = $link['target'];
                        $tmp['title'] = $link['title'];
                        $tmp['language'] = "null";
                        if (isset($link['language'])) {
                            $tmp['language'] = $link['language'];
                        }
                        $tmp['choose'] = false;
                        $tmp['children_choose'] = false;
                        if ($url == $tmp['old_link']) {
                            $tmp['choose'] = true;
                        }

                        if (isset($link['childrens']) and count($link['childrens']) > 0) {
                            $tmp['childrens'] = array();
                            foreach ($link['childrens'] as $sublink) {
                                $tmp2 = array();
                                $tmp2['link'] = $sublink['link'];
                                $tmp2['old_link'] = $tmp2['link'];
                                $tmp2['choose'] = false;
                                $tmp2['link'] = MenuModel::replace($tmp2['link'], false);
                                $tmp2['language'] = "null";
                                $tmp2['target'] = $sublink['target'];
                                if (isset($sublink['language'])) {
                                    $tmp2['language'] = $sublink['language'];
                                }
                                $tmp2['title'] = $sublink['title'];
                                $tmp2['choose'] = false;
                                if ($url == $tmp2['old_link']) {
                                    $tmp2['choose'] = true;
                                    $tmp['children_choose'] = true;
                                }
                                $cansubroot = false;
                                if (count($languages) > 0) {
                                    if (isset($tmp2['language']) and in_array($tmp2['language'], $languages)) {
                                        if ($tmp2['language'] == $current) {
                                            $cansubroot = true;
                                        }
                                    } else {
                                        $cansubroot = true;
                                    }
                                } else {
                                    $cansubroot = true;
                                }
                                if ($cansubroot) {
                                    $tmp['childrens'][] = $tmp2;
                                }
                            }
                        }
                        $canroot = false;
                        if (count($languages) > 0) {
                            if (isset($tmp['language']) and in_array($tmp['language'], $languages)) {
                                if ($tmp['language'] == $current) {
                                    $canroot = true;
                                }
                            } else {
                                $canroot = true;
                            }
                        } else {
                            $canroot = true;
                        }
                        if ($canroot) {
                            $links[] = $tmp;
                        }
                    }
                }
                $result[] = array('id' => $id, 'links' => $links, 'status' => $menu->status);
            }
        }


        if (count($result)) {
            foreach ($result as $arr) {
                $html = "";
                if ($arr['status'] == 1) {
                    $data = array();
                    $data['links'] = $arr['links'];
                    $html = $controller->render("menu" . $arr['id'], $data);
                }
                $render = str_replace("[menu" . $arr['id'] . "]", $html, $render);
            }
        }


        GlobalParams::set("result_render", $render);
    }

    static function listTypes() {
        $result = \plugsystem\GlobalParams::get("load_types_block");
        if (!is_array($result)) {
            $result = array();
        }
        $tables = \db\JsonQuery::all("menus");

        if (count($tables)) {
            foreach ($tables as $table) {

                $id = $table->id . "_menu";
                $result[] = array('id' => $id, 'class' => '\\menu\models\\MenuBlock', 'op' => $table->id, 'value' => 'show', "title" => 'Меню ' . $table->title);
            }
        }


        \plugsystem\GlobalParams::set("load_types_block", $result);
    }

    static function save($menu) {
        $object = \db\JsonQuery::get((int) $menu['id'], "menus");
        if (is_object($object)) {
            $object->title = $menu['title'];
            $object->links = json_encode($menu['links']);
            $object->status = $menu['status'];
            $object->save();
            return true;
        }
        return false;
    }

    static function get($id) {
        $result = null;
        $object = \db\JsonQuery::get((int) $id, "menus");
        if (is_object($object)) {
            $result = array();
            $result['id'] = $object->id;
            $result['title'] = $object->title;
            $result['links'] = json_decode($object->links, true);

            $result['status'] = $object->status;
        }
        return $result;
    }

    static function loadTypes() {
        \plugsystem\models\EventModel::run("load_types", array());
        $result = \plugsystem\GlobalParams::get("load_types");
        if (!is_array($result)) {
            $result = array();
        }






        return $result;
    }

    static function edit($menu) {

        $helper = new \plugsystem\foradmin\Helper;
        $menu = \db\JsonQuery::get((int) $menu['id'], "menus");

        if ((isset($_POST['title']) and is_string($_POST['title']) and strlen($_POST['title']) > 0)) {
            $menu->title = strip_tags($_POST['title']);
        }
        $status = 0;
        if (isset($_POST['status'])) {
            $status = 1;
        }
        $menu->status = $status;

        $menu->save();

        $helper->returnback();
    }

    static function getLink($menu, $id, $subid) {
        if (!(isset($id) and isset($subid) and is_numeric($id) and isset($menu['links'][(int) $id])
                and ( !is_numeric($subid) or ( is_numeric($subid) and isset($menu['links'][(int) $id]['childrens'])) ))) {
            return null;
        }

        $id = (int) $id;
        if (!is_numeric($subid)) {
            $result = array();
            $result['childrens'] = array();
            $result['title'] = $menu['links'][$id]['title'];
            $result['link'] = $menu['links'][$id]['link'];
            $result['language'] = "null";
            if (isset($menu['links'][$id]['language'])) {
                $result['language'] = $menu['links'][$id]['language'];
            }
            $result['sort'] = $menu['links'][$id]['sort'];
            $result['target'] = $menu['links'][$id]['target'];
            if (isset($menu['links'][$id]['childrens'])) {
                $result['childrens'] = $menu['links'][$id]['childrens'];
            }
            return $result;
        } else {
            $subid = (int) $subid;
            $result = array();
            $result['parent'] = array();
            $result['parent'] = $menu['links'][$id];
            $result['parent']['key'] = $id;
            $result['sort'] = $menu['links'][$id]['childrens'][$subid]['sort'];
            $result['title'] = $menu['links'][$id]['childrens'][$subid]['title'];
            $result['link'] = $menu['links'][$id]['childrens'][$subid]['link'];
            $result['target'] = $menu['links'][$id]['childrens'][$subid]['target'];
            $result['language'] = "null";
            if (isset($menu['links'][$id]['childrens'][$subid]['language'])) {
                $result['language'] = $menu['links'][$id]['childrens'][$subid]['language'];
            }
            return $result;
        }
    }

    static function deleteLink($menu, $id_link, $sub_id, $link) {
        $object = \db\JsonQuery::get($menu['id'], 'menus');

        if (isset($link['parent'])) {
            if (!isset($menu['links'][$link['parent']['key']]['childrens'])) {
                $menu['links'][$link['parent']['key']]['childrens'] = array();
            }
            unset($menu['links'][$link['parent']['key']]['childrens'][(int) $sub_id]);
            $menu['links'][$link['parent']['key']]['childrens'] = array_values($menu['links'][$link['parent']['key']]['childrens']);
        } else {
            unset($menu['links'][$id_link]);
            $menu['links'] = array_values($menu['links']);
        }
        MenuModel::save($menu);
    }

    static function saveLink($menu, $id_link, $sub_id, $link) {
        $object = \db\JsonQuery::get($menu['id'], 'menus');
        if ((isset($_POST['title']) and is_string($_POST['title'])) and strlen($_POST['title']) > 0) {
            $link['title'] = $_POST['title'];
        }
        $array_of_target = array("_self", "_blank", "_parent", "_top");
        if (!(isset($_POST['target']) and in_array($_POST['target'], $array_of_target) )) {
            $link['target'] = "_self";
        }
        $link['link'] = $_POST['target'];
        if (isset($_POST['link']) and is_string($_POST['link'])) {
            $link['link'] = strip_tags($_POST['link']);
        }

        $tmp = array();
        $tmp['title'] = $link['title'];
        $tmp['target'] = $link['target'];
        $tmp['link'] = $link['link'];
        $tmp['sort'] = $link['sort'];
        if (\languages\models\LanguageHelp::is()) {
            $languages = \languages\models\LanguageHelp::getAll();
            if (isset($_POST['language']) and is_string($_POST['language']) and in_array($_POST['language'], $languages)) {
                $tmp['language'] = $_POST['language'];
            }
        }
        if (isset($_POST['language']) and $_POST['language'] == "null") {
            $tmp['language'] = "null";
        }
        if (isset($link['parent'])) {
            if (!isset($menu['links'][$link['parent']['key']]['childrens'])) {
                $menu['links'][$link['parent']['key']]['childrens'] = array();
            }
            $menu['links'][$link['parent']['key']]['childrens'][(int) $sub_id] = $tmp;
        } else {
            if (isset($link['childrens'])) {
                $tmp['childrens'] = $link['childrens'];
            }
            $menu['links'][$id_link] = $tmp;
        }
        MenuModel::save($menu);
    }

    static function addLink($menu) {
        if (!(isset($_POST['title']) and is_string($_POST['title'])) and strlen($_POST['title']) > 0) {
            \plugcomponents\Notify::add("Вы не ввели название!", "error");
            return false;
        }
        $array_of_target = array("_self", "_blank", "_parent", "_top");
        if (!(isset($_POST['target']) and in_array($_POST['target'], $array_of_target) )) {
            $_POST['target'] = "_self";
        }
        $link = null;

        if (isset($_POST['link']) and is_string($_POST['link'])) {
            $link = strip_tags($_POST['link']);
        }

        if (is_null($link)) {
            \plugcomponents\Notify::add("Вы не ввели ссылку!", "error");
            return false;
        }
        $arr = array('title' => $_POST['title'], "target" => $_POST['target'], "link" => $_POST['link']);
        if (\languages\models\LanguageHelp::is()) {
            $languages = \languages\models\LanguageHelp::getAll();
            if (isset($_POST['language']) and is_string($_POST['language']) and in_array($_POST['language'], $languages)) {
                $arr['language'] = $_POST['language'];
            }
        }
        if (isset($_POST['language']) and $_POST['language'] == "null") {
            $arr['language'] = "null";
        }
        if (isset($_POST['parent']) and is_numeric($_POST['parent']) and isset($menu['links'][(int) $_POST['parent']])) {
            $arr['sort'] = count($menu['links'][(int) $_POST['parent']]['childrens']);
            $menu['links'][(int) $_POST['parent']]['childrens'][] = $arr;
        } else {
            $arr['childrens'] = array();
            $arr['sort'] = count($menu['links']);

            $menu['links'][] = $arr;
        }
        MenuModel::save($menu);
    }

    static function getAdminAccess() {

        $admin_access = GlobalParams::get("admin_access");
        if (!is_array($admin_access)) {
            $admin_access = array();
        }
        $admin_access['menu_create'] = array('name' => 'menu_create', "title" => "Создание меню");
        $admin_access['menu_delete'] = array('name' => 'menu_delete', "title" => "Удаление меню");
        $admin_access['menu_see'] = array('name' => 'menu_see', "title" => "Просмотр меню");
        $blocks = \db\JsonQuery::all("menus");
        if (count($blocks)) {
            foreach ($blocks as $block) {
                $admin_access['menu_' . $block->id] = array('name' => 'menu_' . $block->id, "title" => "Доступ к меню " . $block->title);
            }
        }


        GlobalParams::set("admin_access", $admin_access);
    }

    static function add() {
        $helper = new \plugsystem\foradmin\Helper;
        if (!(isset($_POST['title']) and is_string($_POST['title']) and strlen($_POST['title']) > 0)) {
            \plugcomponents\Notify::add("Вы не ввели название меню!");
            $helper->returnback();
        }
        $menu = \db\JsonQuery::insert("menus");
        $menu->id = 1;
        $menu->title = strip_tags($_POST['title']);
        $menu->links = json_encode(array());
        $menu->status = 0;
        $menu->save();

        $helper->redirect("menu/update/" . $menu->id);
    }

}
