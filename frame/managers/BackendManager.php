<?php

namespace managers;

use plugsystem\GlobalParams;
use admins\models\AdminAuth;
use plugsystem\models\EventModel;
use plugsystem\models\PluginModel;
use plugsystem\models\ViewModel;

class BackendManager extends \plugsystem\core\AbstractManager {

    protected $option = array(
        'path_to_file' => false,
        'basic_route' => '/',
        'access' => '/pathtoadmin/',
        'plugins_namespace' => 'plugins',
        'plugins_directory' => '',
        'theme_path' => '',
        'query_string' => '',
        'session_class' => '\\plugsystem\models\\SessionModel',
        'namespace_components' => '\\plugcomponents\\',
        'admin_login' => 'admin',
        'admin_password' => 'admin',
        'default_paginator_file' => __DIR__ . '/../vendor/noistudio/plugsystem/paginator.php',
        'files_web_directory' => '/files/tmpfiles/'
    );

    public function __construct($option_array = array()) {
        $option_array['type'] = "backend";
        if (isset($_SERVER['DOCUMENT_ROOT']) and ! isset($option['files_path_directory'])) {
            $option_array['files_path_directory'] = $_SERVER['DOCUMENT_ROOT'] . "/files/tmpfiles/";
        }




        parent::__construct($option_array);

        EventModel::run("before_init", array());
        header("HTTP/1.1 200 OK");
        \db\JsonQuery::init();
        if ($this->option['query_string'] == "/doauth") {
            AdminAuth::check();
        }

        if (!AdminAuth::isLogin()) {
            if ($this->option['query_string'] == "/index" or $this->option['query_string'] == "/") {
                
            } else {
                GlobalParams::$helper->redirect("index");
            }
        } else {

            GlobalParams::set("load_links_content", array());
            EventModel::run("load_links_content", array());
            GlobalParams::set("load_links_global", array());
            EventModel::run("load_links_global", array());
        }
    }

    protected function render($result) {
        $file = "login.php";
        if (AdminAuth::isLogin()) {
            $file = "main.php";
        }
        $data = array();
        $data['plugin'] = $result;
        $data['isdanger'] = false;
        $data['needfile'] = $_SERVER['DOCUMENT_ROOT'] . "/notinstall";
        if (file_exists($_SERVER['DOCUMENT_ROOT'] . "/notinstall")) {
            $data['isdanger'] = true;
        }
        $onlycontent = GlobalParams::get("onlycontent");
        \blocks\models\BlockType::render();
        if (isset($onlycontent) and $onlycontent == true) {
            return $result;
        } else {
            $view = new ViewModel($this->getViewPath($file), $data);
            return $view->render();
        }
    }

}
