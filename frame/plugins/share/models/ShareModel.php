<?php

namespace share\models;

use \plugsystem\GlobalParams;

class ShareModel {

    static function loadLinks() {

        $links = \plugsystem\GlobalParams::get("load_links_global");
        if (!is_array($links)) {
            $links = array();
        }

        $links[] = array(
            'href' => 'share/index',
            'title' => 'Auto-шаринг',
            'nav' => 'share',
            'name_rule' => '',
            'onlyroot' => true,
            'icon' => 'fa-cog',
            'sub' => array()
        );


        \plugsystem\GlobalParams::set("load_links_global", $links);
    }

    static function getAll() {
        $rows = \db\SqlDocument::all("share_params");

        return $rows;
    }

    static function delete($id) {
        \db\SqlDocument::delete("share_params", (int) $id);
    }

    static function get($id) {
        $row = \db\SqlDocument::get("share_params", (int) $id);
        if (isset($row) and is_array($row)) {
            return $row;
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

        $admin_access = \plugsystem\GlobalParams::get("admin_access");
        if (!is_array($admin_access)) {
            $admin_access = array();
        }


        // $admin_access['share'] = array('name' => 'share', "title" => "Доступ к auto-share");



        \plugsystem\GlobalParams::set("admin_access", $admin_access);
    }

    static function startDocumentPublish($link, $row, $shares) {
        try {
            $works = ShareModel::allWorked();

            if (count($works) and count($shares)) {
                foreach ($shares as $val) {
                    $val = (int) $val;
                    if (isset($works[$val])) {
                        $share = $works[$val];
                        $photos_field = explode(",", $share['photos_field']);

                        $images = array();
                        $text = $share['text_field'];
                        foreach ($row as $key => $value) {
                            if (!is_array($value)) {
                                $text = str_replace("[" . $key . "]", $value, $text);
                            } else if (is_array($value) and count($value) > 0) {
                                foreach ($value as $vkey => $vval) {
                                    if (!is_array($vval)) {
                                        $text = str_replace("[" . $key . "." . $vkey . "]", $vval, $text);
                                    }
                                }
                            }
                            if (in_array($key, $photos_field) and is_string($value) and strlen($value) > 0) {
                                $check_file = \plugsystem\GlobalParams::getDocumentRoot() . $value;
                                if (file_exists($check_file)) {
                                    $image_link = "http://" . $_SERVER['HTTP_HOST'] . $value;
                                    $images[] = $image_link;
                                }
                            }
                        }
                        $findstags = ShareModel::find_between($text, "[", "]");
                        foreach ($findstags as $con) {
                            $text = str_replace("[" . $con . "]", "", $text);
                        }

                        if ($share['type_publish'] == "link") {
                            $text = $link;
                        }
                        if ($share['type_publish'] == "textlink") {
                            $text .= "\n\n" . $link;
                        }

                        call_user_func("\\share\\templates\\" . $share['type'] . "ShareModel" . '::publish', $share, $text, $images, $link);
                    }
                }
            }
        } catch (\Exception $e) {
            echo $e->getMessage();
            exit;
        }
    }

    static function startPublish($type, $table, $id, $shares) {
        ob_implicit_flush(1);
        ignore_user_abort(true);
        $data = array();
        set_time_limit(0);
        ini_set('memory_limit', '1280M');
        $havelink = false;
        $row = false;

        try {
            if ($type == "content") {
                $row = \db\SqlQuery::get(array('last_id' => (int) $id), $table);
                $path = GlobalParams::getDocumentRoot() . "/themefrontend/plugin/content/" . $table . "_one.php";
                if (file_exists($path)) {
                    $havelink = true;
                }
                $link = "http://" . $_SERVER['HTTP_HOST'] . "/content/" . $table . "/" . $id;
            } else if ($type == "mg") {
                $row = \mg\MongoQuery::get($table, array('last_id' => (int) $id));
                $path = GlobalParams::getDocumentRoot() . "/themefrontend/plugin/mg/" . $table . "_one.php";
                if (file_exists($path)) {
                    $havelink = true;
                }
                $link = "http://" . $_SERVER['HTTP_HOST'] . "/mg/" . $table . "/" . $id;
            }

            if ($havelink == true and is_array($row)) {
                ShareModel::startDocumentPublish($link, $row, $shares);
            }
        } catch (\Exception $e) {
            echo $e->getMessage();
            exit;
        }
    }

    static function call($type, $table, $id, $shares) {
        $params = \plugsystem\GlobalParams::params();
        $query = http_build_query(array('shares' => $shares));

        //$url = 'http://' . $_SERVER['HTTP_HOST'] . $params['access'] . "share/publish/" . $type . "/" . $table . "/" . $id . "?" . $query;
        ShareModel::startPublish($type, $table, $id, $shares);
        // ShareModel::fast_request($url);
    }

    static function fast_request($url) {
        $setting = stream_context_create(array('http' =>
            array(
                'timeout' => 1, //секунда
            )
        ));

        $result = file_get_contents($url, false, $setting);
    }

    static function allWorked() {
        $all = ShareModel::getAll();
        $result = array();
        if (count($all)) {
            foreach ($all as $key => $row) {

                $isenable = call_user_func("\\share\\templates\\" . $row['type'] . "ShareModel" . '::isEnable', $row, $key);
                if (is_bool($isenable) and $isenable == true) {
                    $row['id'] = $key;
                    $result[(int) $key] = $row;
                }
            }
        }
        return $result;
    }

    static function fastSave($row, $id) {

        $result = call_user_func("\\share\\templates\\" . $row['type'] . "ShareModel" . '::update', $row, $id);
        if (is_array($result) and count($result)) {
            foreach ($result as $key => $val) {
                $row['params'][$key] = $val;
            }
            \db\SqlDocument::update($row, "share_params", $id);
        }
    }

    static function update($row, $id) {
        if ((isset($_POST['title']) and is_string($_POST['title']) and strlen($_POST['title']) > 0)) {
            $row['title'] = strip_tags($_POST['title']);
        }

        if ((isset($_POST['type_publish']) and is_string($_POST['type_publish']) and in_array($_POST['type_publish'], array('link', 'textlink', 'text')))) {
            $row['type_publish'] = $_POST['type_publish'];
        }
        if ((isset($_POST['photos_field']) and is_string($_POST['photos_field']) and strlen($_POST['photos_field']) > 0)) {
            $row['photos_field'] = $_POST['photos_field'];
        }
        if ((isset($_POST['text_field']) and is_string($_POST['text_field']) and strlen($_POST['text_field']) > 0)) {
            $row['text_field'] = $_POST['text_field'];
        }
        if (isset($_POST['params']) and is_array($_POST['params'])) {
            $row['params'] = $_POST['params'];
        }
        \db\SqlDocument::update($row, "share_params", $id);
    }

    static function add() {
        $rows = ShareModel::getAll();


        if (!(isset($_POST['title']) and is_string($_POST['title']) and strlen($_POST['title']) > 0)) {
            \plugsystem\models\NotifyModel::add("Вы не указали название шаблона");
            return false;
        }
        $types = ShareModel::types();
        if (!(isset($_POST['type']) and is_string($_POST['type']) and in_array($_POST['type'], $types))) {
            \plugsystem\models\NotifyModel::add("Вы не указали тип шаблона!");
            return false;
        }
        if (!(isset($_POST['type_publish']) and is_string($_POST['type_publish']) and in_array($_POST['type_publish'], array('link', 'textlink', 'text')))) {
            \plugsystem\models\NotifyModel::add("Вы не указали тип публикации");
            return false;
        }
        if (!(isset($_POST['photos_field']) and is_string($_POST['photos_field']) and strlen($_POST['photos_field']) > 0)) {
            $_POST['photos_field'] = "";
            return false;
        }
        if (!(isset($_POST['text_field']) and is_string($_POST['text_field']) and strlen($_POST['text_field']) > 0)) {
            \plugsystem\models\NotifyModel::add("Вы не ввели поля для текста!");
            return false;
        }


        $row = array();
        $row['title'] = strip_tags($_POST['title']);
        $row['type'] = $_POST['type'];
        $row['type_publish'] = $_POST['type_publish'];
        $row['photos_field'] = $_POST['photos_field'];
        $row['text_field'] = $_POST['text_field'];
        $row['params'] = array();

        return \db\SqlDocument::insert($row, "share_params");
    }

    static function setMenu() {
        $isharemenu = \plugsystem\GlobalParams::get("issharemenu");
        if (\admins\models\AdminAuth::isRoot()) {
            if (!(isset($isharemenu) and (bool) $isharemenu == true)) {
                $html = \plugsystem\GlobalParams::get("plugins_menu");
                if (!is_string($html)) {
                    $html = "";
                }


                $data = array();

                $html .= \plugsystem\GlobalParams::render("/plugin/share/menu/menu.php", $data);

                \plugsystem\GlobalParams::set("plugins_menu", $html);
                \plugsystem\GlobalParams::set("issharemenu", true);
            }
        }
    }

    static function types() {
        $files = scandir(GlobalParams::getDocumentRoot() . "/frame/plugins/share/templates/");
        $arrays = array();
        if (count($files)) {
            foreach ($files as $file) {
                $newfile = str_replace(array(".php", "ShareModel"), "", $file);
                if ($file != $newfile) {
                    $arrays[] = $newfile;
                }
            }
        }
//        $arrays = array(
//            'vk'
//        );
        return $arrays;
    }

}
