<?php

namespace setup\models;

use Yii;

class ImportPlugin {

    private $path_folder = null;
    private $mysql = null;
    private $params = null;
    private $db = null;
    private $copys = array();

    function __construct($path_folder) {

        $session = new \plugsystem\models\SessionModel();

        $gparams = \plugsystem\GlobalParams::params();

        if ($gparams['type'] == "backend") {
            $row = SetupModel::get();
            $this->params = array();
            $this->params['title'] = $row['title'];
            $this->db = Yii::$app->db;
        } else {
            $params = $session->get("params");

            $mysql = $session->get("mysql");
            $db = new \yii\db\Connection([
                'dsn' => 'mysql:host=' . $mysql['host'] . ';dbname=' . $mysql['db'],
                'username' => $mysql['user'],
                'password' => $mysql['password'],
                'charset' => 'utf8',
            ]);
            $this->params = $params;
            $this->mysql = $mysql;
            $db->open();
            $this->db = $db;
        }




        try {
            if (file_exists($path_folder)) {
                $this->path_folder = $path_folder;
                $files = scandir($path_folder);
                $sqls = array();
                if (file_exists($this->path_folder . "files.js")) {
                    $json = json_decode(file_get_contents($this->path_folder . "files.js"), true);
                    if (is_array($json)) {
                        $this->copys = $json;
                    }
                }
                if (count($files)) {
                    foreach ($files as $file) {
                        $tmp = str_replace(".sql", "", $file);
                        if ($file != $tmp) {
                            $sqls[] = $path_folder . $file;
                        }
                    }


                    if (count($sqls)) {
                        $this->execute_sql($sqls);
                    }

                    if (count($this->copys)) {
                        foreach ($this->copys as $from => $to) {
                            if ($from == "json/") {
                                $this->copy_json();
                            } else if ($from == "themefrontend/") {
                                $this->copy_frontend();
                            } else {
                                $path_to_json = \plugsystem\GlobalParams::getDocumentRoot() . "" . $to;
                                $this->delete_from_directory($path_to_json);
                                $this->recurse_copy($this->path_folder . "" . $from, $path_to_json);
                            }
                        }
                    }

                    $check = str_replace("/themeadmin/", "", $this->path_folder);
                    if ($check == $this->path_folder) {
                        $this->delete_from_directory($this->path_folder);
                        rmdir($this->path_folder);
                    }
                }
            }
        } catch (Exception $e) {
            
        }
    }

    private function execute_sql($sqls) {

        foreach ($sqls as $file) {
            $info = pathinfo($file);

            if ($info['basename'] == "install.sql") {
                $this->db->createCommand("SET foreign_key_checks = 0")->execute();
                $tables = $this->db->schema->getTableNames();
                foreach ($tables as $table) {
                    $this->db->createCommand()->dropTable($table)->execute();
                }
                $this->db->createCommand("SET foreign_key_checks = 1")->execute();
            }
            $sql = file_get_contents($file);
            $this->db->createCommand($sql)->execute();
        }
    }

    private function delete_from_directory($dir) {
        try {
            return $this->rmdir($dir);
        } catch (Exception $e) {
            
        }
    }

    private function rmdir($dir, $delete = false) {
        try {
            if (is_dir($dir)) {
                $objects = scandir($dir);
                foreach ($objects as $object) {
                    if ($object != "." && $object != "..") {
                        if (is_dir($dir . "/" . $object))
                            $this->rmdir($dir . "/" . $object, true);
                        else {
                            if ($object != ".htaccess") {
                                if (file_exists($dir . "/" . $object)) {
                                    unlink($dir . "/" . $object);
                                }
                            }
                        }
                    }
                }
                if ($delete) {
                    rmdir($dir);
                }
            }
        } catch (Exception $e) {
            
        }
    }

    private function copy_frontend() {
        $path_to_json = \plugsystem\GlobalParams::getDocumentRoot() . "/themefrontend/";
        $this->delete_from_directory($path_to_json);
        $this->recurse_copy($this->path_folder . "themefrontend/", $path_to_json);
    }

    public function getFiles() {
        $document_root = \plugsystem\GlobalParams::getDocumentRoot();
        $files = array();
        $db_content = file_get_contents($document_root . "/frame/config/db_sample.php");
        if (count($this->mysql)) {
            foreach ($this->mysql as $key => $val) {
                $db_content = str_replace("%%mysql_" . $key . "%%", $val, $db_content);
            }
        }
        $db_file = array('file' => $document_root . "/frame/config/db.php", 'content' => $db_content, 'status' => false);

        $web_content = file_get_contents($document_root . "/frame/config/web_sample.php");

        $web_file = array('file' => $document_root . "/frame/config/web.php", 'content' => $web_content, 'status' => false);
        try {
            if (isset(Yii::$app->db)) {
                $db_file['status'] = true;
                $web_file['status'] = true;
            }
        } catch (\Exception $e) {
            $db_file['status'] = false;
            $web_file['status'] = false;
        }
        $files[] = $web_file;
        $files[] = $db_file;
        $config_content = file_get_contents($document_root . "/themeadmin/name/install/config_example");
        if (count($this->params)) {
            foreach ($this->params as $key => $val) {
                $config_content = str_replace("%%" . $key . "%%", $val, $config_content);
            }
        }
        $content_file = array('file' => $document_root . "/config.php", 'content' => $config_content, 'status' => false);
        $params = \plugsystem\GlobalParams::params();
        if (isset($params['checkinstall'])) {
            $content_file['status'] = true;
        }
        $files[] = $content_file;



        return $files;
    }

    private function copy_json() {
        $path_to_json = \plugsystem\GlobalParams::getDocumentRoot() . "/frame/json/";

        $this->delete_from_directory($path_to_json);
        $this->recurse_copy($this->path_folder . "json/", $path_to_json);
        $params = \plugsystem\GlobalParams::params();


        $setup_data_json = file_get_contents(\plugsystem\GlobalParams::getDocumentRoot() . "/frame/json/setup.data.json");
        $setup_data_json = str_replace("%%name_site%%", $this->params['title'], $setup_data_json);
        $setup_data_json = str_replace("%%lic%%", "", $setup_data_json);


        file_put_contents(\plugsystem\GlobalParams::getDocumentRoot() . "/frame/json/setup.data.json", $setup_data_json);
    }

    public function recurse_copy($src, $dst) {
        $dir = opendir($src);
        @mkdir($dst);
        while (false !== ( $file = readdir($dir))) {
            if (( $file != '.' ) && ( $file != '..' )) {
                if (is_dir($src . '/' . $file)) {
                    $this->recurse_copy($src . '/' . $file, $dst . '/' . $file);
                } else {
                    copy($src . '/' . $file, $dst . '/' . $file);
                }
            }
        }
        closedir($dir);
    }

}
