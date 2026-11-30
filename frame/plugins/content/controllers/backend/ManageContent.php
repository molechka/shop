<?php

namespace content\controllers\backend;

use content\models\TableModel;
use content\models\SqlModel;
use plugsystem\GlobalParams;
use plugsystem\models\NotifyModel;
use plugsystem\foradmin\UserAdmin;

class ManageContent extends \plugsystem\core\FrontendController {

    public function __construct() {
        parent::__construct();
        GlobalParams::set("nav", "content");
    }

    public function actionIndex($nametable, $on_page) {
        if (!\admins\models\AdminAuth::have("content_" . $nametable) and ! \admins\models\AdminAuth::have("allcontent")) {
            GlobalParams::$helper->returnback();
            exit;
        }
        if (\content\models\TableConfig::isExist($nametable)) {
            GlobalParams::set("subnav", $nametable);

            $offset = GlobalParams::$helper->c("paginator")->get();
            $model = new \content\models\DynamicTables($nametable);
            $table = $model->getTable();
            $json_fields = json_decode($table->fields, true);
            $typefield = array();
            foreach ($json_fields as $key => $val) {

                $typefield[$key] = $val;
            }
            $condition = array('and');
            if (isset($_GET['conditions']) and is_array($_GET['conditions']) and count($_GET['conditions'])) {
                foreach ($_GET['conditions'] as $namefield) {
                    if ($namefield == "enable") {

                        if (isset($_GET['enable']) and (string) $_GET['enable'] == "on") {
                            $condition[] = array($nametable . ".enable" => 1);
                        } else if (isset($_GET['enable']) and (string) $_GET['enable'] == "off") {
                            $condition[] = array($nametable . ".enable" => 0);
                        }
                    } else if ($namefield == "_lng") {
                        if (\languages\models\LanguageHelp::is()) {
                            $languages = \languages\models\LanguageHelp::getAll();
                            if (isset($_GET['_lng']) and in_array($_GET['_lng'], $languages)) {
                                $condition[] = array($nametable . "._lng" => $_GET['_lng']);
                            }
                        }
                    } else if (isset($_GET[$namefield]) and isset($_GET['type_' . $namefield])) {

                        $types_array = array("=", "!=", ">", ">=", "<", "<=", 'LIKE');


                        if (isset($_GET['type_' . $namefield]) and is_string($_GET['type_' . $namefield]) and in_array($_GET['type_' . $namefield], $types_array)) {

                            $class = "\\content\\fields\\" . $typefield[$namefield]['type'];
                            $obj = new $class($_GET[$namefield], $namefield, $typefield[$namefield]['options']);
                            $curval = $obj->set();

                            if (is_null($curval)) {
                                
                            } else {
                                $condition[] = array($_GET['type_' . $namefield], $nametable . "." . $namefield, $curval);
                            }
                        } else if (!(isset($_GET['type_' . $namefield]) )) {
                            
                        } else {
                            
                        }
                    }
                }
            }

            if (count($condition) > 1) {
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
            $data['needroute'] = false;
            $path = GlobalParams::getDocumentRoot() . "/themefrontend/plugin/content/" . $nametable . "_list.php";
            if (file_exists($path)) {
                $data['needroute'] = true;
            }
            $data['table'] = $table;
            $json_fields = json_decode($table->fields, true);
            $forarray = array();
            foreach ($json_fields as $key => $val) {
                if (isset($_GET[$key])) {
                    $forarray[$key] = $_GET[$key];
                }
            }

            $data['fields_search'] = \content\models\RowModel::editFields($nametable, $forarray, false);
            if ($this->isExists($nametable . "_list")) {
                return $this->render($nametable . "_list", $data);
            } else {
                return $this->render("list", $data);
            }
        }
    }

    public function actionDoupdate($nametable, $id) {
        if ((!\admins\models\AdminAuth::have("content_" . $nametable) and ! \admins\models\AdminAuth::have("allcontent"))) {
            GlobalParams::$helper->returnback();
            exit;
        }
        $row = $row = \db\SqlQuery::get(array('last_id' => $id), $nametable);
        if (is_array($row)) {

            $result = \content\models\RowModel::operation_update($nametable, $row, $id);
            if ($result) {
                // NotifyModel::add("Успешно обновлено!");
                // GlobalParams::$helper->redirect('content/manage/index/'.$nametable);
                $array = array('type' => 'success', 'message' => 'Успешно обновлено!');
                if (isset($_POST['btnaccept'])) {
                    $array['stop'] = 1;
                }

                $row = $row = \db\SqlQuery::get(array('last_id' => $id), $nametable);
                if (isset($row['enable']) and $row['enable'] == 1) {
                    if (isset($_POST['shares']) and count($_POST['shares'])) {
                        \share\models\ShareModel::call("content", $nametable, $id, $_POST['shares']);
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
        if ((!\admins\models\AdminAuth::have("content_" . $nametable) and ! \admins\models\AdminAuth::have("allcontent"))) {
            GlobalParams::$helper->returnback();
            exit;
        }
        $result = \content\models\RowModel::operation_add($nametable, array(), $id);

        if ($result) {
            // NotifyModel::add("Успешно добавлен!");
            // GlobalParams::$helper->redirect('content/manage/index/'.$nametable);
            $array = array('type' => 'success', 'message' => 'Успешно добавлен!');
            if (isset($_POST['btnaccept'])) {
                //NotifyModel::add("Успешно добавлен!");
                $array['link'] = GlobalParams::$helper->link("content/manage/update/" . $nametable . "/" . $result);
            }
            $id = (int) $result;
            $row = $row = \db\SqlQuery::get(array('last_id' => $id), $nametable);
            if (isset($row['enable']) and $row['enable'] == 1) {
                if (isset($_POST['shares']) and count($_POST['shares'])) {
                    \share\models\ShareModel::call("content", $nametable, $id, $_POST['shares']);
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
        if ((!\admins\models\AdminAuth::have("content_" . $nametable) and ! \admins\models\AdminAuth::have("allcontent"))) {
            GlobalParams::$helper->returnback();
            exit;
        }
        $row = \content\models\RowModel::editFields($nametable, array(), false);
        GlobalParams::set("subnav", $nametable);
        if (is_array($row) and count($row) > 0) {
            $model = new \content\models\DynamicTables($nametable);
            $data = array();
            $data['table'] = $model->getTable();
            $data['row'] = $row;
            $data['actions'] = \content\models\TableConfig::actions();
            $data['share_templates'] = \share\models\ShareModel::allWorked();

            $data['csrf'] = GlobalParams::$helper->c("csrf")->input();
            if ($this->isExists($nametable . "_add")) {
                return $this->render($nametable . "_add", $data);
            } else {
                return $this->render("add", $data);
            }
        }
    }

    public function actionEnable($nametable, $id) {
        if ((!\admins\models\AdminAuth::have("content_" . $nametable) and ! \admins\models\AdminAuth::have("allcontent"))) {
            GlobalParams::$helper->returnback();
            exit;
        }
        $row = \db\SqlQuery::get(array('last_id' => $id), $nametable);
        $update = array();
        $update['enable'] = 0;
        if ((int) $row['enable'] == 0) {
            $update['enable'] = 1;
        }
        \db\SqlQuery::update($nametable, $update, array('last_id' => (int) $id));
        GlobalParams::$helper->returnback();
    }

    public function actionOps($nametable) {
        if ((!\admins\models\AdminAuth::have("content_" . $nametable) and ! \admins\models\AdminAuth::have("allcontent"))) {
            GlobalParams::$helper->returnback();
            exit;
        }
        \content\models\RowModel::run_multioperations($nametable);
        GlobalParams::$helper->returnback();
    }

    public function actionUpdate($nametable, $id) {
        if ((!\admins\models\AdminAuth::have("content_" . $nametable) and ! \admins\models\AdminAuth::have("allcontent"))) {
            GlobalParams::$helper->returnback();
            exit;
        }

        $row = \db\SqlQuery::get(array('last_id' => $id), $nametable);
        $model = new \content\models\DynamicTables($nametable);
        GlobalParams::set("subnav", $nametable);
        if (is_array($row)) {
            $data = array();
            $data['table'] = $model->getTable();

            $data['row'] = \content\models\RowModel::editFields($nametable, $row);
            $json = json_decode($row['action'], true);
            if (!is_array($json)) {
                $json = null;
            }
            $row['action'] = $json;
            $data['document'] = $row;
            $data['actions'] = \content\models\TableConfig::actions();
            $data['id'] = $id;
            $data['share_templates'] = \share\models\ShareModel::allWorked();
            $path = GlobalParams::getDocumentRoot() . "/themefrontend/plugin/content/" . $nametable . "_one.php";
            if (file_exists($path)) {
                $data['needroute'] = true;
            }
            $data['csrf'] = GlobalParams::$helper->c("csrf")->input();
            if ($this->isExists($nametable . "_edit")) {
                return $this->render($nametable . "_edit", $data);
            } else {
                return $this->render("edit", $data);
            }
        }
    }

    public function actionDelete($nametable, $id) {
        if ((!\admins\models\AdminAuth::have("content_" . $nametable) and ! \admins\models\AdminAuth::have("allcontent"))) {
            GlobalParams::$helper->returnback();
            exit;
        }
        $row = \db\SqlQuery::get(array('last_id' => $id), $nametable);

        if (is_array($row)) {

            \db\SqlQuery::delete($nametable, array('last_id' => $id));
        }
        GlobalParams::$helper->returnback();

        exit;
    }

}
