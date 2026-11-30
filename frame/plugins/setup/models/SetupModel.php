<?php

namespace setup\models;

class SetupModel {

    static function isSupport() {
        $params = \plugsystem\GlobalParams::params();

        if (isset($params['issupport']) and $params['issupport'] == true) {
            return true;
        } else {
            return false;
        }
    }

    static function install() {
        $zip_path = null;
        $path_to_plugin;
        if (isset($_POST['zip']) and is_string($_POST['zip']) and file_exists(\plugsystem\GlobalParams::getDocumentRoot() . "" . $_POST['zip'])) {
            $pathinfo = pathinfo(\plugsystem\GlobalParams::getDocumentRoot() . $_POST['zip']);

            if (isset($pathinfo['extension']) and $pathinfo['extension'] == "zip") {
                $path_to_plugin = \plugsystem\GlobalParams::getDocumentRoot() . "/files/install/" . $pathinfo['filename'] . "/";
                $zip_path = \plugsystem\GlobalParams::getDocumentRoot() . $_POST['zip'];
            }
        }
        if (is_null($zip_path)) {
            \plugcomponents\Notify::add("Вы не выбрали zip архив");
            return false;
        }
        $zip = new \ZipArchive;
        if ($zip->open($zip_path) === TRUE) {
            $zip->extractTo(\plugsystem\GlobalParams::getDocumentRoot() . "/files/install/");
            $zip->close();
            \plugcomponents\Notify::add("Ваш плагин успешно установлен!");

            $import = new ImportPlugin($path_to_plugin);
        } else {
            \plugcomponents\Notify::add("Произошла ошибка!");
            return false;
        }
    }

    static function getAdminAccess() {

        $admin_access = \plugsystem\GlobalParams::get("admin_access");
        if (!is_array($admin_access)) {
            $admin_access = array();
        }
        $admin_access['setup_all'] = array('name' => 'setup_all', "title" => "Доступ к настройки сайта ");
        $admin_access['setup_main'] = array('name' => 'setup_main', "title" => "Настройка главной страницы");
        $admin_access['setup_examples'] = array('name' => 'setup_examples', "title" => "Примеры страниц");



        \plugsystem\GlobalParams::set("admin_access", $admin_access);
    }

    static function get() {
        $tmp = \db\JsonQuery::get(null, "setup", "id");
        $result = array();
        $result['title'] = "";
        $result['meta_keywords'] = "";
        $result['meta_description'] = "";
        $result['html'] = "";
        $result['footer'] = "";
        $result['tmp'] = "";
        $result['langs'] = array();

        if (is_object($tmp)) {
            foreach ($result as $key => $val) {
                if (isset($tmp->$key)) {
                    $val = $tmp->$key;
                    $result[$key] = $val;
                }
            }


            if (!is_array($result['langs'])) {
                $result['langs'] = json_decode($result['langs'], true);
                if (!is_array($result['langs'])) {
                    $result['langs'] = array();
                }
            }
        }
        return $result;
    }

    static function save() {

//        if (count($_POST)) {
//            foreach ($_POST as $key => $val) {
//                if (is_string($val)) {
//                    $val = str_replace("'", "", $val);
//                    $val = str_replace('"', "", $val);
//                    $_POST[$key] = $val;
//                }
//            }
//        }
        if (!(isset($_POST['title']) and is_string($_POST['title']) and strlen($_POST['title']) > 0)) {
            \plugcomponents\Notify::add("Вы не указали название веб-сайта");
            return false;
        }
        if (!(isset($_POST['meta_keywords']) and is_string($_POST['meta_keywords']) and strlen($_POST['meta_keywords']) > 0)) {
            $_POST['meta_keywords'] = "";
        }
        if (!(isset($_POST['meta_description']) and is_string($_POST['meta_description']) and strlen($_POST['meta_description']) > 0)) {
            $_POST['meta_description'] = "";
        }
        if (!(isset($_POST['html']) and is_string($_POST['html']) and strlen($_POST['html']) > 0)) {
            $_POST['html'] = "";
        }

        if (!(isset($_POST['footer']) and is_string($_POST['footer']) and strlen($_POST['footer']) > 0)) {
            $_POST['footer'] = "";
        }
        $tmp = \db\JsonQuery::get(null, "setup", "id");
        $langs = array();
        if (\languages\models\LanguageHelp::is()) {
            $languages = \languages\models\LanguageHelp::getAll();
            foreach ($languages as $lang) {
                $langs[$lang] = array();

                if ((isset($_POST['title_' . $lang]) and is_string($_POST['title_' . $lang]) and strlen($_POST['title_' . $lang]) > 0)) {
                    $langs[$lang]['title'] = htmlspecialchars($_POST['title_' . $lang]);
                }
                if ((isset($_POST['meta_keywords_' . $lang]) and is_string($_POST['meta_keywords_' . $lang]) and strlen($_POST['meta_keywords_' . $lang]) > 0)) {
                    $langs[$lang]['meta_keywords'] = htmlspecialchars($_POST['meta_keywords_' . $lang]);
                }
                if ((isset($_POST['meta_description_' . $lang]) and is_string($_POST['meta_description_' . $lang]) and strlen($_POST['meta_description_' . $lang]) > 0)) {
                    $langs[$lang]['meta_description'] = htmlspecialchars($_POST['meta_description_' . $lang]);
                }
            }
        }


        if (is_object($tmp)) {
            $tmp->title = htmlspecialchars($_POST['title']);
            $tmp->meta_keywords = htmlspecialchars($_POST['meta_keywords']);
            $tmp->meta_description = htmlspecialchars($_POST['meta_description']);
            $tmp->html = $_POST['html'];
            $tmp->footer = $_POST['footer'];
            $tmp->langs = json_encode($langs);

            $tmp->save();
        } else {
            $newsetup = \db\JsonQuery::insert("setup");
            $newsetup->id = 1;
            $newsetup->title = strip_tags($_POST['title']);
            $newsetup->meta_keywords = strip_tags($_POST['meta_keywords']);
            $newsetup->meta_description = strip_tags($_POST['meta_description']);
            $newsetup->html = $_POST['html'];
            $newsetup->footer = $_POST['footer'];
            $newsetup->langs = json_encode($langs);
            $newsetup->save();
        }

        return true;
    }

}
