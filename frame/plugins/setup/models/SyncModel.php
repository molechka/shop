<?php

namespace setup\models;

class SyncModel {

    private $dir;
    private $files;
    private $notcopy = array();

    function __construct($dir, $files) {
        if (is_dir($dir) and is_array($files) and count($files)) {
            $params = \plugsystem\GlobalParams::params();
            $notcopy = array();
            if (isset($params['update_not_changes']) and is_array($params['update_not_changes'])) {
                $notcopy = $params['update_not_changes'];
            }

            $this->parse_notcopy($notcopy);
            $this->dir = $dir;
            $this->files = $files;
        } else {
            new \Exception("Неизвестная планете ошибка!");
        }
    }

    private function parse_notcopy($notcopy) {
        if (is_array($notcopy) and count($notcopy)) {
            include $_SERVER['DOCUMENT_ROOT'] . "/config.php";
            if (isset($options) and is_array($options) and count($options) > 0) {
                foreach ($options as $manager => $option) {
                    if (count($option)) {
                        foreach ($option as $key_opt => $opt) {
                            foreach ($notcopy as $key => $path) {
                                if (!is_array($opt)) {
                                    $notcopy[$key] = str_replace("{" . $manager . "." . $key_opt . "}", $opt, $path);
                                }
                            }
                        }
                    }
                }
            }
            foreach ($notcopy as $key => $path) {
                $notcopy[$key] = str_replace("//", "/", $path);
            }




            $this->notcopy = $notcopy;
        }
        if (UpdateModel::havePlugin("mg")) {
            $this->notcopy[] = "/frame/db/SqlDocument.php";
            $this->notcopy[] = "/frame/db/AuthHelper.php";
        }
        $this->notcopy[] = "/frame/plugins/setup/models/SampleModel.php";
    }

    public function start() {
        $this->copy_frame();
        $this->copy_frontend();
        $this->copy_backend();
        $this->copy_install();
        $this->copy_info();
    }

    private function copy_info() {
        $root = \plugsystem\GlobalParams::getDocumentRoot() . "/files/install/result/";
        copy($root . "/version", \plugsystem\GlobalParams::getDocumentRoot() . "/version");
        copy($root . "/info", \plugsystem\GlobalParams::getDocumentRoot() . "/info");
    }

    private function copy_backend() {
        if (isset($this->files['themeadmin/name/']) and is_dir($this->dir . "themeadmin/name/")) {
            $from = $this->dir . "themeadmin/name/";
            $to = $this->files['themeadmin/name/'];
            $scandir = scandir($from);
            if (count($scandir)) {
                foreach ($scandir as $file) {
                    if ($file != "." and $file != "..") {
                        $notreplace = array("main.php", "index_page.php", "login.php", "support.php");
                        if (!in_array($file, $notreplace)) {
                            if (is_dir($this->dir . "themeadmin/name/" . $file)) {
                                if ($this->isCan($to . "" . $file . "/")) {
                                    $this->copy_with_replace($this->dir . "themeadmin/name/" . $file . "/", $to . "" . $file . "/");
                                }
                            }
                        }
                    }
                }
            }
        }
    }

    private function copy_install() {
        if (isset($this->files['themeadmin/name/install/']) and is_dir($this->dir . "themeadmin/name/install/")) {
            $from = $this->dir . "themeadmin/name/install/";
            $to = $this->files['themeadmin/name/install/'];
            $scandir = scandir($from);
            if (count($scandir)) {
                foreach ($scandir as $file) {
                    if ($file != "." and $file != "..") {

                        if (is_dir($this->dir . "themeadmin/name/" . $file)) {
                            $this->copy_with_replace($this->dir . "themeadmin/name/install/" . $file, $to . "" . $file . "/");
                        }
                    }
                }
            }
        }
    }

    private function copy_frontend() {
        if (isset($this->files['themefrontend/']) and is_dir($this->dir . "themefrontend/")) {
            $from = $this->dir . "themefrontend/";
            $to = $this->files['themefrontend/'];
            $scandir = scandir($from);
            if (count($scandir)) {
                foreach ($scandir as $file) {
                    if ($file != "." and $file != "..") {

                        if ($file == "plugin") {
                            if (is_dir($this->dir . "themefrontend/plugin")) {
                                if ($to . "plugin/") {
                                    $this->copy_not_replace($this->dir . "themefrontend/plugin", $to . "plugin/");
                                }
                            }
                        }
                    }
                }
            }
        }
    }

    private function isCan($full_path) {

        if (is_array($this->notcopy) and count($this->notcopy)) {
            foreach ($this->notcopy as $dir) {
                $newpath = str_replace($dir, "", $full_path);
                if ($full_path != $newpath) {
                    return false;
                }
            }
        }

        return true;
    }

    private function copy_frame() {
        $params = \plugsystem\GlobalParams::params();
        $notcopy = array();
        if (isset($params['update_not_changes']) and is_array($params['update_not_changes'])) {
            $notcopy = $params['update_not_changes'];
        }
        if (isset($this->files['frame/']) and is_dir($this->dir . "frame/")) {
            $from = $this->dir . "frame/";
            $to = $this->files['frame/'];
            $scandir = scandir($from);
            if (count($scandir)) {
                foreach ($scandir as $file) {
                    if ($file != "." and $file != "..") {

                        if ($this->isCan($to . $file)) {

                            if ($file == "json") {
                                if (is_dir($this->dir . "frame/json")) {
                                    $this->copy_not_replace($this->dir . "frame/json/", $to . "json/");
                                    $this->parse_json($this->dir . "frame/json/", $to . "json/");
                                }
                            } else if ($file == "mainconf") {
                                
                            } else if ($file == "config") {
                                
                            } else if (in_array($file, $notcopy)) {
                                
                            } else if ($file == "mongodb") {
                                if (UpdateModel::havePlugin("mg")) {
                                    $this->copy_with_replace($this->dir . "frame/mongodb/mg/", $to . "plugins/mg/");
                                }
                            } else {
                                if (is_dir($this->dir . "frame/" . $file)) {
                                    $this->copy_with_replace($this->dir . "frame/" . $file . "/", $to . $file . "/");
                                } else {
                                    if (file_exists($to . $file)) {
                                        unlink($to . $file);
                                    }
                                    copy($this->dir . "frame/" . $file, $to . $file);
                                }
                            }
                        }
                    }
                }
            }
        }
    }

    private function parse_json($from, $to) {
        $scandir = scandir($from);
        if (count($scandir)) {
            foreach ($scandir as $file) {

                $new = str_replace(".config.json", "", $file);
                if ($file != $new) {
                    $original_json = json_decode(file_get_contents($to . $file), true);

                    $new_json = json_decode(file_get_contents($to . $file), true);

                    if (is_array($original_json) and is_array($new_json)) {
                        if (isset($original_json['schema']) and is_array($original_json['schema'])
                                and isset($new_json['schema']) and is_array($new_json['schema'])) {
                            if (count($new_json['schema']) != $original_json['schema']) {
                                $new_json['last_id'] = $original_json['last_id'];

                                file_put_contents($from . $file, json_encode($new_json));
                                copy($from . $file, $to . $file);
                            }
                        }
                    }
                }
            }
        }
    }

    private function copy_with_replace($from, $to) {
        $scandir = scandir($from);
        //echo "scandir ".$from;
// echo  "<br>scandir result<br>";
//var_dump($scandir);
//echo "<br>";
        if (!file_exists($to)) {
            mkdir($to);
        }
        if (count($scandir)) {
            foreach ($scandir as $file) {
                if ($file != "." and $file != "..") {
                    //echo "isdir ".$from."".$file;
//echo "<br>";
//var_dump(is_dir($from . "" . $file."/"));
///echo "<br>";
                    if ($this->isCan($to . $file)) {
                        if (is_dir($from . "" . $file . "/")) {
                            $this->copy_with_replace($from . $file . "/", $to . $file . "/");
                        } else {
                            if (file_exists($to . $file)) {
                                unlink($to . $file);
                            }
                            copy($from . $file, $to . $file);
//echo "copy  from ".$from . $file."  to ".$to . $file . "";
//echo "<br>";
                        }
                    }
                }
            }
        }
    }

    private function copy_not_replace($from, $to) {
        $scandir = scandir($from);
        if (!file_exists($to)) {
            mkdir($to);
        }
        if (count($scandir)) {
            foreach ($scandir as $file) {
                if ($file != "." and $file != "..") {
                    if ($this->isCan($to . $file)) {
                        if (is_dir($from . "" . $file)) {
                            $this->copy_not_replace($from . $file . "/", $to . $file . "/");
                        } else {
                            if (!file_exists($to . $file)) {
                                copy($from . $file, $to . $file);
                            }
                        }
                    }
                }
            }
        }
    }

}
