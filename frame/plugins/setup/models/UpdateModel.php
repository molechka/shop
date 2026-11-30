<?php

namespace setup\models;

class UpdateModel {

    static function havePlugin($nameplugin) {
        if (class_exists("\\" . $nameplugin . "\\config")) {
            return true;
        } else {
            return false;
        }
    }

    static function getKey() {
        $key = null;
        $path_conf = \plugsystem\GlobalParams::getDocumentRoot() . "/frame/mainconf";
        $content = file_get_contents($path_conf);
        $version = file_get_contents(\plugsystem\GlobalParams::getDocumentRoot() . "/version");
        $json = json_decode($content, true);

        if (is_array($json) and isset($json['key']) and isset($json['obj'])) {
            $key = $json['key'];
            $hash = $json['obj'];
        }
        if (is_null($key)) {
            if (file_exists(\plugsystem\GlobalParams::getDocumentRoot() . "/frame/lic") and is_dir(\plugsystem\GlobalParams::getDocumentRoot() . "/frame/lic")) {
                $files = scandir(\plugsystem\GlobalParams::getDocumentRoot() . "/frame/lic");
                if (count($files)) {
                    foreach ($files as $file) {
                        if ($file != "." and $file != "..") {
                            $key = file_get_contents(\plugsystem\GlobalParams::getDocumentRoot() . "/frame/lic/" . $file);
                            break;
                        }
                    }
                }
            }
        }
        return $key;
    }

    static function check() {
        $key = UpdateModel::getKey();
        $version = "";
        if (file_exists(\plugsystem\GlobalParams::getDocumentRoot() . "/version")) {
            $version = file_get_contents(\plugsystem\GlobalParams::getDocumentRoot() . "/version");
        }

        if (!is_null($key)) {

            $result = SampleModel::sendRequest("/check/update/new", array('domain' => $_SERVER['HTTP_HOST'], 'version' => $version, 'content' => $key));

            if ($result == "yes") {

                return true;
            }
        }
        return false;
    }

    static function download() {
        $key = UpdateModel::getKey();

        if (!is_null($key)) {

            $result = SampleModel::sendRequest("/check/update/download", array('domain' => $_SERVER['HTTP_HOST'], 'content' => $key));

            file_put_contents(\plugsystem\GlobalParams::getDocumentRoot() . "/files/install/contento_current.zip", $result);
        }
    }

    static function prepare() {
        $zip = new \ZipArchive;
        UpdateModel::download();

        $res = $zip->open(\plugsystem\GlobalParams::getDocumentRoot() . "/files/install/contento_current.zip");

        if ($res === TRUE) {
            if ($iconData = $zip->getFromName("result/info")) {
                file_put_contents(\plugsystem\GlobalParams::getDocumentRoot() . "/files/install/info", $iconData);
            }
            if ($iconData2 = $zip->getFromName("result/version")) {
                file_put_contents(\plugsystem\GlobalParams::getDocumentRoot() . "/files/install/version", $iconData2);
            }

            $zip->close();
        } else {
            
        }
    }

    static function clear() {
        $folder = \plugsystem\GlobalParams::getDocumentRoot() . "/files/install/result";
        if (file_exists($folder)) {
            UpdateModel::recurseRmdir($folder);
        }
        unlink(\plugsystem\GlobalParams::getDocumentRoot() . "/files/install/contento_current.zip");
        unlink(\plugsystem\GlobalParams::getDocumentRoot() . "/files/install/info");
        unlink(\plugsystem\GlobalParams::getDocumentRoot() . "/files/install/version");
    }

    static function recurseRmdir($dir) {
        $files = array_diff(scandir($dir), array('.', '..'));
        foreach ($files as $file) {
            (is_dir("$dir/$file")) ? UpdateModel::recurseRmdir("$dir/$file") : unlink("$dir/$file");
        }
        return rmdir($dir);
    }

    static function start() {
        $zip = new \ZipArchive;
        try {
            if ($zip->open(\plugsystem\GlobalParams::getDocumentRoot() . "/files/install/contento_current.zip") === TRUE) {
                $zip->extractTo(\plugsystem\GlobalParams::getDocumentRoot() . "/files/install/");
                $zip->close();
                $json = file_get_contents(\plugsystem\GlobalParams::getDocumentRoot() . "/files/install/result/files.js");
                $files = json_decode($json, true);

                if (!(is_array($files) and count($files))) {
                    \plugsystem\models\NotifyModel::add("Файл files.js не найден, установить обновления невозможно!");
                    return false;
                }
                include \plugsystem\GlobalParams::getDocumentRoot() . "/config.php";

                if (count($files)) {
                    foreach ($files as $key => $val) {
                        $origin_val = $val;
                        foreach ($options as $manager => $arr) {
                            foreach ($arr as $subkey => $subval) {
                                if (!is_array($subval)) {
                                    $find_string = "%%" . $manager . "." . $subkey . "%%";
                                    if ($find_string == $val) {
                                        $files[$key] = $subval;
                                    }
                                }
                            }
                        }
                        if ($val == "/frame/") {
                            $files[$key] = \plugsystem\GlobalParams::getDocumentRoot() . "/frame/";
                        }
                    }
                    $dir = \plugsystem\GlobalParams::getDocumentRoot() . "/files/install/result/";
                    $sync = new SyncModel($dir, $files);
                    $sync->start();

                    return true;
                }
            } else {
                
            }
        } catch (\Exception $e) {
            \plugsystem\models\NotifyModel::add($e->getMessage() . " " . $e->getFile() . " " . $e->getLine());

            \plugsystem\models\NotifyModel::add("На директории frame , themefrontend , themeadmin/name ,files/install  установите права 777 ");
            return false;
        }
    }

}
