<?php

namespace mg\controllers\backend;

use mg\models\TableModel;
use mg\models\SqlModel;
use plugsystem\GlobalParams;
use plugsystem\models\NotifyModel;
use plugsystem\foradmin\UserAdmin;

class ManageMg extends \plugsystem\core\FrontendController {

    public function __construct() {
        parent::__construct();
        GlobalParams::set("nav", "content");
    }

    public function actionIndex($nametable, $lang = "null", $on_page) {
        if (!\admins\models\AdminAuth::have("content_mg_" . $nametable) and ! \admins\models\AdminAuth::have("allcontent")) {
            GlobalParams::$helper->returnback();
            exit;
        }

        if (\languages\models\LanguageHelp::is() and is_string($lang)) {
            $all = \languages\models\LanguageHelp::getAll();
            if (!in_array($lang, $all)) {
                $lang = "null";
            }
        } else {
            $lang = "null";
        }

        if (\mg\core\CollectionModel::isExist($nametable)) {

            GlobalParams::set("subnav", "mg_" . $nametable);

            $offset = GlobalParams::$helper->c("paginator")->get();
            $model = new \mg\core\DynamicCollection($nametable, $lang);
            $table = $model->getCollection();
            $json_fields = json_decode($table->fields, true);
            $typefield = array();
            foreach ($json_fields as $key => $val) {

                $typefield[$key] = $val;
            }


            $condition = array('$and' => array());
            if (isset($_GET['conditions']) and is_array($_GET['conditions']) and count($_GET['conditions'])) {
                foreach ($_GET['conditions'] as $namefield) {
                    if ($namefield == "enable") {

                        if (isset($_GET['enable']) and (string) $_GET['enable'] == "on") {
                            $condition['$and'][] = array(".enable" => 1);
                        } else if (isset($_GET['enable']) and (string) $_GET['enable'] == "off") {
                            $condition['$and'][] = array(".enable" => 0);
                        }
                    } else if (isset($_GET[$namefield]) and isset($_GET['type_' . $namefield])) {

                        $types_array = array("=", "!=", ">", ">=", "<", "<=", 'LIKE');


                        if (isset($_GET['type_' . $namefield]) and is_string($_GET['type_' . $namefield]) and in_array($_GET['type_' . $namefield], $types_array)) {

                            $class = "\\mg\\fields\\" . $typefield[$namefield]['type'];

                            $obj = new $class($_GET[$namefield], $namefield, $typefield[$namefield]['options']);
                            $_POST[$namefield] = $_GET[$namefield];


                            $curval = $obj->value();

                            $dbfield = $obj->dbfield();


                            if (is_null($curval)) {
                                
                            } else {
                                if ($_GET['type_' . $namefield] == "=") {
                                    $condition['$and'][] = array($dbfield => $curval);
                                } else if ($_GET['type_' . $namefield] == "!=") {
                                    $condition['$and'][] = array($dbfield => array('$ne' => $curval));
                                } else if ($_GET['type_' . $namefield] == ">") {
                                    $condition['$and'][] = array($dbfield => array('$gt' => $curval));
                                } else if ($_GET['type_' . $namefield] == ">=") {
                                    $condition['$and'][] = array($dbfield => array('$gte' => $curval));
                                } else if ($_GET['type_' . $namefield] == "<") {
                                    $condition['$and'][] = array($dbfield => array('$lt' => $curval));
                                } else if ($_GET['type_' . $namefield] == "<=") {
                                    $condition['$and'][] = array($dbfield => array('$lte' => $curval));
                                } else if ($_GET['type_' . $namefield] == "LIKE") {
                                    $condition['$and'][] = array($dbfield => array('$options' => 'i', '$regex' => $curval));
                                }
                            }
                        } else if (!(isset($_GET['type_' . $namefield]) )) {
                            
                        } else {
                            
                        }
                    }
                }
            }


            if (count($condition['$and']) > 0) {
                $model->condition($condition);
            }

            if (isset($on_page) and is_string($on_page) and $on_page == "all") {

                $data = $model->all();

                $data['pages'] = "";
            } else {
                if (!(is_numeric($on_page) and (int) $on_page > 0)) {
                    $on_page = 20;
                }
                $model->offset($offset);
                $model->limit($on_page);

                $data = $model->all();
                $data['pages'] = GlobalParams::$helper->c("paginator")->show($data['count'], $offset, $on_page);
            }

            $data['fields'] = $model->getFieldsinList();

            $data['collection'] = $table;
            $json_fields = json_decode($table->fields, true);
            $forarray = array();
            foreach ($json_fields as $key => $val) {
                if (isset($_GET[$key])) {
                    $forarray[$key] = $_GET[$key];
                }
            }

            $data['fields_search'] = \mg\core\RowModel::editFields($nametable, $forarray, false);

            $data['route'] = $this->config->getRoute();
            $data['needroute'] = false;
            $data['lang'] = $lang;
            $path = GlobalParams::getDocumentRoot() . "/themefrontend/plugin/mg/" . $nametable . "_list.php";
            if (file_exists($path)) {
                $data['needroute'] = true;
            }
            if ($this->isExists($nametable . "_list")) {
                return $this->render($nametable . "_list", $data);
            } else {
                return $this->render("list", $data);
            }
        }
    }

    public function actionDoupdate($nametable, $id, $lang) {
        if ((!\admins\models\AdminAuth::have("content_mg_" . $nametable) and ! \admins\models\AdminAuth::have("allcontent"))) {
            GlobalParams::$helper->returnback();
            exit;
        }
        if (\languages\models\LanguageHelp::is() and is_string($lang)) {
            $all = \languages\models\LanguageHelp::getAll();
            if (!in_array($lang, $all)) {
                $lang = "null";
            }
        } else {
            $lang = "null";
        }

        $row = \mg\MongoQuery::get($nametable, array('last_id' => (int) $id));
        if (is_array($row)) {

            $result = \mg\core\RowModel::operation_update($nametable, $row, $id, $lang);

            if ($result) {
                // NotifyModel::add("Успешно обновлено!");
                // GlobalParams::$helper->redirect('content/manage/index/'.$nametable);
                $array = array('type' => 'success', 'message' => 'Успешно обновлено!');
                if (isset($_POST['btnaccept'])) {
                    $array['stop'] = 1;
                }


                $row = \mg\MongoQuery::get($nametable, array('last_id' => (int) $id));
                if (isset($row['enable']) and $row['enable'] == 1) {
                    if (isset($_POST['shares']) and count($_POST['shares'])) {
                        \share\models\ShareModel::call("mg", $nametable, $id, $_POST['shares']);
                    }
                }
            } else {
                // NotifyModel::add("При обновлении произошла ошибка!");
                // GlobalParams::$helper->returnback();
                $notifys = \plugcomponents\Notify::getAll();

                $message = 'При обновлении произошла ошибка!';
                if (isset($notifys[0])) {
                    $message = $notifys[0]['message'];
                }
                $array = array('type' => 'error', 'message' => $message);
            }
        }
        echo json_encode($array);
        exit;
    }

    public function actionDoadd($nametable, $id) {
        if ((!\admins\models\AdminAuth::have("content_mg_" . $nametable) and ! \admins\models\AdminAuth::have("allcontent"))) {
            GlobalParams::$helper->returnback();
            exit;
        }
        $result = \mg\core\RowModel::operation_add($nametable, array(), $id);

        if ($result) {
            // NotifyModel::add("Успешно добавлен!");
            // GlobalParams::$helper->redirect('content/manage/index/'.$nametable);
            $array = array('type' => 'success', 'message' => 'Успешно добавлен!');

            if (isset($_POST['btnaccept'])) {
                //NotifyModel::add("Успешно добавлен!");
                $array['link'] = GlobalParams::$helper->link("mg/manage/update/" . $nametable . "/" . $result['last_id']);
            }
            $id = (int) $result['last_id'];
            $row = \mg\MongoQuery::get($nametable, array('last_id' => (int) $id));
            if (isset($row['enable']) and $row['enable'] == 1) {
                if (isset($_POST['shares']) and count($_POST['shares'])) {
                    \share\models\ShareModel::call("mg", $nametable, $id, $_POST['shares']);
                }
            }
        } else {
            // NotifyModel::add("При создании произошла ошибка!");
            // GlobalParams::$helper->returnback();
            $notifys = \plugcomponents\Notify::getAll();

            $message = 'При создании произошла ошибка!';
            if (isset($notifys[0])) {
                $message = $notifys[0]['message'];
            }
            $array = array('type' => 'error', 'message' => $message);
        }
        echo json_encode($array);

        exit;
    }

    public function actionAdd($nametable, $id) {
        if ((!\admins\models\AdminAuth::have("content_mg_" . $nametable) and ! \admins\models\AdminAuth::have("allcontent"))) {
            GlobalParams::$helper->returnback();
            exit;
        }
        $row = \mg\core\RowModel::editFields($nametable, array(), false);
        GlobalParams::set("subnav", $nametable);
        if (is_array($row) and count($row) > 0) {
            $model = new \mg\core\DynamicCollection($nametable);
            $data = array();
            $data['collection'] = $model->getCollection();
            $data['row'] = $row;
            $data['actions'] = \content\models\TableConfig::actions();
            $data['share_templates'] = array();
            $path = GlobalParams::getDocumentRoot() . "/themefrontend/plugin/mg/" . $nametable . "_one.php";
            if (file_exists($path)) {
                $data['needroute'] = true;
                $data['share_templates'] = \share\models\ShareModel::allWorked();
            }
            $data['csrf'] = GlobalParams::$helper->c("csrf")->input();
            if ($this->isExists($nametable . "_add")) {
                return $this->render($nametable . "_add", $data);
            } else {
                return $this->render("add", $data);
            }
        }
    }

    public function actionEnable($nametable, $id) {
        if ((!\admins\models\AdminAuth::have("content_mg_" . $nametable) and ! \admins\models\AdminAuth::have("allcontent"))) {
            GlobalParams::$helper->returnback();
            exit;
        }

        $row = \mg\MongoQuery::get($nametable, array('last_id' => (int) $id));
        if (is_array($row)) {
            $update = array();
            $update['enable'] = 0;
            if (isset($row['enable']) and (int) $row['enable'] == 0) {
                $update['enable'] = 1;
            }

            \mg\MongoQuery::update($update, $nametable, array('last_id' => (int) $id));
        }

        GlobalParams::$helper->returnback();
    }

    public function actionClone($nametable, $id) {
        if ((!\admins\models\AdminAuth::have("content_mg_" . $nametable) and ! \admins\models\AdminAuth::have("allcontent"))) {
            GlobalParams::$helper->returnback();
            exit;
        }
        $row = \mg\MongoQuery::get($nametable, array('last_id' => (int) $id));
        if (is_array($row)) {
            unset($row['last_id']);
            unset($row['order_last_id']);
            unset($row['_id']);
            \mg\MongoQuery::insert($row, $nametable);
        }
        GlobalParams::$helper->returnback();
    }

    public function actionOps($nametable) {
        if ((!\admins\models\AdminAuth::have("content_mg_" . $nametable) and ! \admins\models\AdminAuth::have("allcontent"))) {
            GlobalParams::$helper->returnback();
            exit;
        }

        \mg\core\RowModel::run_multioperations($nametable);
        GlobalParams::$helper->returnback();
    }

    public function actionUpdate($nametable, $id, $lang) {
        if ((!\admins\models\AdminAuth::have("content_mg_" . $nametable) and ! \admins\models\AdminAuth::have("allcontent"))) {
            GlobalParams::$helper->returnback();
            exit;
        }
        if (\languages\models\LanguageHelp::is() and is_string($lang)) {
            $all = \languages\models\LanguageHelp::getAll();
            if (!in_array($lang, $all)) {
                $lang = "null";
            }
        } else {
            $lang = "null";
        }


        $row = \mg\MongoQuery::get($nametable, array('last_id' => (int) $id));
        $model = new \mg\core\DynamicCollection($nametable);
        GlobalParams::set("subnav", "mg_" . $nametable);
        if (is_array($row)) {
            $data = array();
            $data['collection'] = $model->getCollection();

            $data['row'] = \mg\core\RowModel::editFields($nametable, $row, false, "", "", $lang);
            if (!isset($row['action'])) {
                $row['action'] = "";
            }
            $json = json_decode($row['action'], true);

            if (!is_array($json)) {
                $json = null;
            }
            $row['action'] = $json;
            $data['document'] = $row;
            $data['actions'] = \content\models\TableConfig::actions();
            $data['id'] = $id;
            $data['route'] = $this->config->getRoute();
            $data['csrf'] = GlobalParams::$helper->c("csrf")->input();
            $data['needroute'] = false;
            $data['share_templates'] = array();
            $data['lang'] = $lang;
            $path = GlobalParams::getDocumentRoot() . "/themefrontend/plugin/mg/" . $nametable . "_one.php";
            if (file_exists($path)) {
                $data['needroute'] = true;
                $data['share_templates'] = \share\models\ShareModel::allWorked();
            }
            if ($this->isExists($nametable . "_edit")) {
                return $this->render($nametable . "_edit", $data);
            } else {
                return $this->render("edit", $data);
            }
        }
    }

    public function actionDelete($nametable, $id) {
        if ((!\admins\models\AdminAuth::have("content_mg_" . $nametable) and ! \admins\models\AdminAuth::have("allcontent"))) {
            GlobalParams::$helper->returnback();
            exit;
        }

        $row = \mg\MongoQuery::get($nametable, array('last_id' => (int) $id));

        if (is_array($row)) {


            \mg\MongoQuery::delete($nametable, array('last_id' => (int) $id));
        }
        GlobalParams::$helper->returnback();

        exit;
    }

}
