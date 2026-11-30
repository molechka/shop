<?php

namespace managers;

use plugsystem\GlobalParams;
use routes\models\RoutesModel;
use plugsystem\models\EventModel;
use plugsystem\models\PluginModel;
use plugsystem\models\ViewModel;

class FrontendManager extends \plugsystem\core\AbstractManager {

    protected $option = array(
        'path_to_file' => false,
        'basic_route' => '/',
        'access' => '',
        'plugins_namespace' => 'plugins',
        'plugins_directory' => '',
        'theme_path' => '',
        'query_string' => '',
        'session_class' => '\\plugsystem\models\\SessionModel',
        'namespace_components' => '\\plugcomponents\\',
        'default_paginator_file' => __DIR__ . '/../paginator.php'
    );
    protected $object = null;

    public function __construct($option_array = array()) {
        $option_array['type'] = "frontend";
        header("HTTP/1.1 200 OK");
        GlobalParams::set("main_setting", $option_array);
        if (isset($option_array['onlyhttps']) and $option_array['onlyhttps'] === true) {
            if (!(isset($_SERVER['HTTPS']) and $_SERVER['HTTPS'] == "on")) {
                $helper = new \plugsystem\foradmin\Helper;
                $helper->redirect("https://" . $_SERVER['SERVER_NAME'] . "" . $option_array['query_string'], false);
            }
        }
        if (!file_exists(GlobalParams::getDocumentRoot() . "/notinstall")) {



            $option_array['query_string'] = RoutesModel::replacenew($option_array['query_string']);
            $http = "http://";
            if (isset($_SERVER['HTTPS'])) {
                $http = "https://";
            }
            $option_array['current_url'] = $http . $_SERVER['HTTP_HOST'] . $option_array['query_string'];
            $option_array['query_string'] = \routes\models\KleinModel::url($option_array['query_string'], $option_array);
            parent::__construct($option_array);
            \db\JsonQuery::init();
            EventModel::run("before_init", array());
            if (isset($option_array["post_validate"])) {
                $post_validate = new \plugcomponents\PostValid($option_array["post_validate"]);
            }
            \blocks\models\BlockType::render();
        } else {
            echo "<p><a href='/install/clear'>для начала установки продукта нажмите сюда</p>";

            exit;
        }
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

    private function replaceurls($content, $path, $newtoold = true) {
        $content = RoutesModel::replace($content, $newtoold);

        return $content;
    }

    protected function render($result) {


        $file = "main.php";

        if (is_null($result) and ( $this->option['query_string'] != "" and $this->option['query_string'] != "/" and $this->option['query_string'] != "/404")) {
            header("Location: /404");

            die();
        }
        if ($this->option['query_string'] == "/404") {
            $file = "404.php";
            header("HTTP/1.0 404 Not Found");
            header("HTTP/1.1 404 Not Found");
            header("Status: 404 Not Found");
            \Yii::$app->response->statusCode = 404;
        }

        $data = array();

        $data['plugin'] = $result;
        $home = \setup\models\SetupModel::get();
        $data['ishome'] = false;
        if ($file != "404.php") {

            if (!isset($data['plugin'])) {
                $data['plugin'] = $home['html'];
                $data['ishome'] = true;
            }
        }

        $data['footer'] = $home['footer'];

        $isajax = GlobalParams::get("isajax");

        if (isset($_GET['isajax'])) {
            $isajax = true;
        }



        if (!(is_bool($isajax) and $isajax === true )) {
            $view = new ViewModel($this->getViewPath($file), $data);
            $result = $view->render();
        } else {
            $result = $data['plugin'];
        }
//        $isneedemail = \user\models\UserModel::isNeedEmail();
//        $is_page_need_email = GlobalParams::get("is_page_need_email");
//        if ($isneedemail) {
//            if (!(is_bool($is_page_need_email) and (bool) $is_page_need_email == true)) {
//                $helper = new \plugsystem\foradmin\Helper;
//                $helper->redirect("/user/needreg/index");
//                exit;
//            }
//        }
        $result = $this->replaceurls($result, $this->option['theme_path'], false);
        $result = \routes\models\KleinModel::replace($result);



        return $result;
    }

    public function start($onlyresult = false) {
        $return_result = null;


        $result = $this->plugin_model->find($this->option['query_string']);

        if ($onlyresult == true) {
            $return_result = $result;
        } else {
            $return_result = $this->render($result);
        }
        if (!is_array($return_result)) {
            GlobalParams::set("result_render", $return_result);
            EventModel::run("before_return", array());
            $return_result = GlobalParams::get("result_render");

            if (\languages\models\LanguageHelp::is()) {

                $return_result = str_replace("{lang}", \languages\models\LanguageHelp::get(), $return_result);
            }
        }
        if (\languages\models\LanguageHelp::is()) {
            GlobalParams::set("result_render", $return_result);
            \languages\models\LanguageHelp::parse();
            $return_result = GlobalParams::get("result_render");
        }
        return $return_result;
    }

}
