<?php

namespace blocks\models;

use routes\models\RoutesModel;
use yii\db\Connection;
use Yii;
use yii\db\Query;
use plugsystem\GlobalParams;
use plugsystem\models\NotifyModel;

class BlocksModel {

    public static $ids = array();

    static function getPublic($id) {
        $object = \db\JsonQuery::get((int) $id, "blocks");

        if (is_object($object)) {
            $result = array();

            $html_languages = array();
            if (isset($object->html_languages)) {
                $tmp = json_decode($object->html_languages, true);
                if (is_array($tmp)) {
                    $html_languages = $tmp;
                }
            }

            $result['id'] = $object->id;
            $result['title'] = $object->title;
            $result['params'] = json_decode($object->params, true);
            $result['type_arr'] = json_decode($object->type_arr, true);
            $result['type'] = $object->type;
            $result['status'] = $object->status;
            $result['html'] = $object->html;


            if (\languages\models\LanguageHelp::is()) {

                $languages = \languages\models\LanguageHelp::getAll();
                $current = \languages\models\LanguageHelp::get();
                foreach ($languages as $lang) {
                    $result['html_' . $lang] = "";
                    if (isset($html_languages[$lang])) {
                        $result['html_' . $lang] = $html_languages[$lang];
                    }
                }
                if (isset($result['html_' . $current]) and is_string($result['html_' . $current]) and strlen($result['html_' . $current]) > 0) {
                    $result['html'] = $result['html_' . $current];
                }
            }




            return $result;
        } else {
            return null;
        }
    }

    static function find_between($string = "", $start = "", $end = "", $greedy = false) {
        if (is_null($string)) {
            $string = "";
        }
        $start = preg_quote($start);
        $end = preg_quote($end);

        $format = '/(%s)(.*';
        if (!$greedy)
            $format .= '?';
        $format .= ')(%s)/';

        $pattern = sprintf($format, $start, $end);
        preg_match_all($pattern, $string, $matches);

        return $matches[2];
    }

    static function getAdminAccess() {

        $admin_access = GlobalParams::get("admin_access");
        if (!is_array($admin_access)) {
            $admin_access = array();
        }
        $admin_access['block_create'] = array('name' => 'block_create', "title" => "Создание блоков");
        $admin_access['block_delete'] = array('name' => 'block_delete', "title" => "Удаление блоков");
        $admin_access['block_see'] = array('name' => 'block_see', "title" => "Просмотр блоков");
        $blocks = \db\JsonQuery::all("blocks");
        if (count($blocks)) {
            foreach ($blocks as $block) {
                $admin_access['block_' . $block->id] = array('name' => 'block_' . $block->id, "title" => "Доступ к блоку " . $block->title);
            }
        }


        GlobalParams::set("admin_access", $admin_access);
    }

    public static function execute($first = true) {
        $render = GlobalParams::get("result_render");
        $ids = BlocksModel::find_between($render, "[block", "]");



        $newids = array();
        $default_code = array();
        $user_params = array();
        foreach ($ids as $id) {
            $def = $id;
            if (!is_numeric($id)) {

                $json = json_decode($id, true);
                if (is_array($json) and isset($json['id'])) {

                    $id = $json['id'];
                    $array = array();
                    $array['id'] = $id;
                    $array['params'] = $json;
                    $array['def'] = $def;
                    $newids[] = $array;
                    unset($json['id']);
                }
            } else {
                if (!in_array($id, $newids)) {

                    $array = array();
                    $array['id'] = $id;
                    $array['params'] = array();
                    $array['def'] = $id;
                    $newids[] = $array;
                }
            }
        }
        $ids = $newids;

        if (is_array($ids) and count($ids)) {
            $blocks = BlocksModel::all($ids);

            if (count($blocks)) {
                foreach ($ids as $arr) {

                    $id = $arr['id'];
                    if (isset($blocks[(int) $id])) {
                        $block = $blocks[(int) $id];
                        if ($block['type'] == "html") {
                            if (\languages\models\LanguageHelp::is()) {
                                $current_lang = \languages\models\LanguageHelp::get();
                                if (isset($block['html_languages'][$current_lang])) {
                                    $block['html'] = $block['html_languages'][$current_lang];
                                }
                            }
                            $render = str_replace("[block" . $arr['def'] . "]", $block['html'], $render);
                        } else {

                            $html = BlockType::run($block, $arr['params']);

                            $render = str_replace("[block" . $arr['def'] . "]", $html, $render);
                        }
                    }
                }
            }
            foreach ($ids as $id) {
                $render = str_replace("[block" . $id['def'] . "]", "", $render);
            }
        }




        $render = RoutesModel::replace($render);
        GlobalParams::set("result_render", $render);
        if ($first == true) {
            BlocksModel::execute(false);
        }
    }

    static function all($ids) {
        $result = array();
        $objects = \db\JsonQuery::all("blocks");
        if (count($objects)) {
            foreach ($objects as $object) {
                $html_languages = array();
                if (isset($object->html_languages)) {
                    $tmp = json_decode($object->html_languages, true);
                    if (is_array($tmp)) {
                        $html_languages = $tmp;
                    }
                }
                $tmp = array();
                $tmp['title'] = $object->title;
                $tmp['status'] = $object->status;
                $tmp['params'] = json_decode($object->params, true);
                $tmp['type_arr'] = json_decode($object->type_arr, true);
                $tmp['html_languages'] = $html_languages;
                $tmp['html'] = $object->html;
                $tmp['id'] = $object->id;
                $tmp['type'] = $object->type;
                if ($object->status == 1) {
                    $result[(int) $object->id] = $tmp;
                }
            }
        }
        return $result;
    }

    public static function update($block) {
        $object = \db\JsonQuery::get($block['id'], "blocks");

        if (isset($_POST['title']) and is_string($_POST['title']) and strlen($_POST['title']) > 0) {
            $block['title'] = strip_tags($_POST['title']);
        }
        $block['status'] = 0;
        if (isset($_POST['status'])) {
            $block['status'] = 1;
        }
        if (isset($_POST['html']) and is_string($_POST['html'])) {
            $block['html'] = $_POST['html'];
        }
        if (\languages\models\LanguageHelp::is()) {
            $block['html_languages'] = array();
            $languages = \languages\models\LanguageHelp::getAll();
            if (count($languages)) {
                foreach ($languages as $lang) {
                    if (isset($_POST['html_' . $lang]) and is_string($_POST['html_' . $lang])) {
                        $block['html_languages'][$lang] = $_POST['html_' . $lang];
                    }
                    if (isset($block['html_' . $lang])) {
                        unset($block['html_' . $lang]);
                    }
                }
            }
        }
        $type = null;
        $type_arr = null;

        if ((isset($_POST['type']) and is_string($_POST['type']) and strlen($_POST['type']) > 0)) {

            if ($_POST['type'] == "html") {
                $block['type'] = "html";
                $block['type_arr'] = array('id' => 'html');
            } else {

                $block['type_arr'] = BlockType::getById($_POST['type']);


                if (is_array($block['type_arr'])) {
                    $block['type'] = $block['type_arr']['id'];
                }
            }
        }

        if (isset($_POST['param']) and is_array($_POST['param']) and count($_POST['param'])) {
            $block['params'] = BlockType::validate($block['type'], $_POST['param']);
            if (!is_array($block['params'])) {
                return false;
            }
        }


        \db\JsonQuery::save($block, "blocks", $object);

        return true;
    }

    static function get($id, $withtype = true) {
        $object = \db\JsonQuery::get((int) $id, "blocks");

        if (is_object($object)) {
            $result = array();

            $html_languages = array();
            if (isset($object->html_languages)) {
                $tmp = json_decode($object->html_languages, true);
                if (is_array($tmp)) {
                    $html_languages = $tmp;
                }
            }
            $result['id'] = $object->id;
            $result['title'] = $object->title;
            $result['params'] = json_decode($object->params, true);
            $result['type_arr'] = json_decode($object->type_arr, true);
            $result['type'] = $object->type;
            $result['status'] = $object->status;
            $result['html'] = $object->html;
            if (\languages\models\LanguageHelp::is()) {
                $languages = \languages\models\LanguageHelp::getAll();
                foreach ($languages as $lang) {
                    $result['html_' . $lang] = "";
                    if (isset($html_languages[$lang])) {
                        $result['html_' . $lang] = $html_languages[$lang];
                    }
                }
            }

            if ($withtype) {
                $result['typehtml'] = BlockType::showEdit($result['type_arr'], $result['params'], $result);
            }
            return $result;
        } else {
            return null;
        }
    }

    public static function add() {
        $result = false;

        if (!(isset($_POST['title']) and is_string($_POST['title']) and strlen($_POST['title']) > 0)) {
            \plugcomponents\Notify::add("Вы не указали название блока!");
            return false;
        }
        if (!(isset($_POST['html']) and is_string($_POST['html']) and strlen($_POST['html']) > 0)) {
            $_POST['html'] = "";
        }

        $type = null;
        $type_arr = null;
        if ((isset($_POST['type']) and is_string($_POST['type']) and strlen($_POST['type']) > 0)) {
            if ($_POST['type'] == "html") {
                $type = "html";
                $type_arr = array('id' => 'html');
            } else {
                $type_arr = BlockType::getById($_POST['type']);
                if (is_array($type_arr)) {
                    $type = $_POST['type'];
                }
            }
        }

        if (is_null($type)) {
            \plugcomponents\Notify::add("Вы не выбрали тип блока!", "error");
            return false;
        }
        $params = null;

        if (isset($_POST['param']) and is_array($_POST['param']) and count($_POST['param'])) {
            $params = BlockType::validate($_POST['type'], $_POST['param']);
        } else {
            $params = array();
        }

        if (is_null($params)) {


            return false;
        }
        $array = array();
        $array['id'] = 1;
        $array['title'] = strip_tags($_POST['title']);
        $array['type'] = $_POST['type'];
        $array['type_arr'] = $type_arr;
        $array['params'] = $params;
        $array['html'] = $_POST['html'];
        $array['status'] = 1;

        $tmp = \db\JsonQuery::save($array, "blocks");

        return $tmp;
    }

}
