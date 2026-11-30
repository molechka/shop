<?php

namespace managers;

use plugsystem\GlobalParams;
use routes\models\RoutesModel;
use plugsystem\models\EventModel;
use plugsystem\models\PluginModel;
use plugsystem\models\ViewModel;

class InstallManager extends \plugsystem\core\AbstractManager {

    protected $option = array(
        'path_to_file' => false,
        'basic_route' => '/install/',
        'access' => '',
        'plugins_namespace' => 'plugins',
        'plugins_directory' => '',
        'theme_path' => '',
        'query_string' => '',
        'session_class' => '\\plugsystem\models\\SessionModel',
        'namespace_components' => '\\plugcomponents\\',
        'default_paginator_file' => __DIR__ . '/../paginator.php'
    );

    public function __construct($option_array = array()) {
        $option_array['type'] = "install";
        if (!file_exists(GlobalParams::getDocumentRoot() . "/notinstall")) {
            echo 'denied';
            exit;
        }


        parent::__construct($option_array);
    }

    /*
      функция которая заменяет альтернативные ссылки на настоящие
      пример файла urls.json

      [
      {"url":"/content/page/1","newurl":"/aboutus"}
      ]

      в случае если newtoold=true
      то newurl заменяет на url
      если false то наоборот
     */

    protected function render($result) {
        $session = new \plugsystem\models\SessionModel();
        $file = "/step1.php";

        if ($this->option['query_string'] != "/index" and file_exists($this->getViewPath($this->option['query_string'] . ".php"))) {
            $file = $this->option['query_string'] . ".php";
        }

        $data = array();
        $dir = GlobalParams::getDocumentRoot();
        $isnext = true;
        if ($this->option['query_string'] == "/clear") {
            $session->delete("mysql");
            $session->delete("params");
        }

        if ($file == "/step1.php") {
            $file_perms = array();
            $file_perms[] = array('file' => "/files/", 'access' => '0755');
            $file_perms[] = array('file' => "/files/tmpfiles/", 'access' => '0755');
            $file_perms[] = array('file' => "/frame/json/", 'access' => '0755');

            $file_perms[] = array('file' => "/frame/runtime/", 'access' => '0755');
            $file_perms[] = array('file' => "/frame/mainconf", 'access' => '0755');
            foreach ($file_perms as $key => $arr) {
                $type = substr(sprintf('%o', fileperms($dir . $arr['file'])), -4);
                $file_perms[$key]['type'] = $type;
                $file_perms[$key]['good'] = true;
                if ($type != $arr['access'] and $type != "0777") {
                    $isnext = false;
                }

                $file_perms[$key]['good'] = $isnext;
            }



            $data['file_perms'] = $file_perms;
            $data['isnext'] = $isnext;
            $data['iscurl'] = function_exists('curl_version');

            $data['isphpgd'] = extension_loaded('gd') && function_exists('gd_info');
            $data['isimagick'] = extension_loaded('imagick');
            $data['ispdomysql'] = extension_loaded('pdo_mysql');
            if ($isnext and $data['iscurl'] and $data['isphpgd']
                    and $data['isimagick']
                    and $data['ispdomysql']
            ) {
                $data['isnext'] = true;
            }
        }

        if ($file == "/step2.php") {
            $data['mysql_host'] = "localhost";
            $data['mysql_db'] = "";
            $data['mysql_user'] = "";
            $data['mysql_password'] = "";
            if (isset($_POST['mysql_host'])) {
                $data['mysql_host'] = $_POST['mysql_host'];
            }
            if (isset($_POST['mysql_db'])) {
                $data['mysql_db'] = $_POST['mysql_db'];
            }
            if (isset($_POST['mysql_user'])) {
                $data['mysql_user'] = $_POST['mysql_user'];
            }
            if (isset($_POST['mysql_password'])) {
                $data['mysql_password'] = $_POST['mysql_password'];
            }
            if (isset($_POST['mysql_host'])) {


                $hostname = trim($_POST['mysql_host']);

                $username = trim($_POST['mysql_user']);

                $password = trim($_POST['mysql_password']);

                $database = trim($_POST['mysql_db']);

                try {
                    $conn = new \mysqli($hostname, $username, $password);

                    if ($conn->connect_error) {
                        $data['notconnect'] = true;
                    } else {
                        $mysql_array = array();
                        $mysql['host'] = trim($_POST['mysql_host']);
                        $mysql['user'] = trim($_POST['mysql_user']);
                        $mysql['password'] = trim($_POST['mysql_password']);
                        $mysql['db'] = trim($_POST['mysql_db']);
                        $session = new \plugsystem\models\SessionModel;
                        $session->set("mysql", $mysql);

                        GlobalParams::$helper->redirect("step3");
                    }
                } catch (\Exception $e) {
                    $data['notconnect'] = true;
                }
            }
        }
        if ($file == "/step3.php") {
            if (isset($_POST['_csrf'])) {
                $error['title'] = false;
                $error['adminfolder'] = false;
                $error['login'] = false;
                $error['password'] = false;
                $error['type'] = true;
                if (!(isset($_POST['title']) and is_string($_POST['title']) and strlen($_POST['title']))) {
                    $error['title'] = true;
                    \plugcomponents\Notify::add("Вы не ввели название веб-сайта");
                }
                if (!(isset($_POST['adminfolder']) and is_string($_POST['adminfolder']) and ctype_alnum($_POST['adminfolder']))) {
                    $error['adminfolder'] = true;
                    \plugcomponents\Notify::add("Поле папка с админ.панелью должна содержать только латинские буквы!");
                }
                if (!(isset($_POST['login']) and is_string($_POST['login']) and ctype_alnum($_POST['login']))) {
                    $error['login'] = true;
                    \plugcomponents\Notify::add("Поле Логин администратора должен содержать только латинские буквы!");
                }
                if (!(isset($_POST['password']) and is_string($_POST['password']) and strlen($_POST['password']) > 5)) {
                    $error['password'] = true;
                    \plugcomponents\Notify::add("Поле пароль администратора должен содержать  больше 5 символов");
                }
                $lic = false;

                if (isset($_FILES['lic']['tmp_name'])) {
                    $content = file_get_contents($_FILES['lic']['tmp_name']);
                    $check_licence = \setup\models\SampleModel::verify($content);

                    if (!$check_licence) {
                        $error['password'] = true;
                        \plugcomponents\Notify::add("Ваша лицензия не действительна!");
                    }
                }




                if (isset($_POST['type']) and is_string($_POST['type']) and file_exists($this->getViewPath("/" . $_POST['type'] . "/json"))) {
                    $have_error = false;
                    $error['type'] = false;
                    foreach ($error as $key => $res) {

                        if ($res == true) {

                            $have_error = true;
                            break;
                        }
                    }


                    if (!$have_error) {

                        $source_folder = $this->getViewPath("/" . $_POST['type'] . "/");
                        $params = array();
                        $params['title'] = strip_tags($_POST['title']);
                        $params['adminfolder'] = $_POST['adminfolder'];
                        $params['login'] = $_POST['login'];
                        $params['password'] = $_POST['password'];
                        $params['type'] = $_POST['type'];
                        $session = new \plugsystem\models\SessionModel;
                        $session->set("params", $params);
                    } else {
                        $data['err'] = true;
                    }
                }
            }
        }


        $tmp_mysql = $session->get("mysql");
        $tmp_params = $session->get("params");

        if (isset($tmp_mysql) and is_array($tmp_mysql) and ! isset($data['err'])
                and isset($tmp_params) and is_array($tmp_params)) {
            $params = $session->get("params");
            $source_folder = $this->getViewPath("/" . $params['type'] . "/");
            $model = new \setup\models\ImportPlugin($source_folder);

            $data['files'] = $model->getFiles();

            $data['params'] = $params;
            $data['finishstep'] = false;
            if (count($data['files'])) {
                foreach ($data['files'] as $arr) {
                    if ($arr['status']) {
                        $data['finishstep'] = true;
                        break;
                    }
                }
            }

            if ($file != "/show.php") {
                \setup\models\SampleModel::finish();
                $file = "/finish.php";
            }
            $data['deletefile'] = GlobalParams::getDocumentRoot() . "/notinstall";
        }
        $plugin = "";
        if ($file != "/main.php") {


            $file = $this->getViewPath($file);
            $tmp = new ViewModel($file, $data);
            $plugin = $tmp->render();
        }



        $data['plugin'] = $plugin;
        $main = new ViewModel($this->getViewPath("/main.php"), $data);
        $result = $main->render();
        $result = str_replace("{asset}", "/themefrontend/name/", $result);

        return $result;
    }

}
