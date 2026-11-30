<?php

namespace content\controllers\backend;

use content\models\TableModel;
use plugsystem\GlobalParams;
use plugsystem\foradmin\UserAdmin;

class TablesContent extends \plugsystem\core\FrontendController {

    public function __construct() {
        parent::__construct();
        GlobalParams::set("nav", "content");
        GlobalParams::set("subnav", "tables");
    }

    function sortByTitle($a, $b) {
        return $a['title'] - $b['title'];
    }

    public function actionSelect() {
        $data = array();
        $data['fields'] = \content\models\TableConfig::fields();
        echo $this->render("select", $data);
        exit;
    }

    public function actionIndex() {
        if (!\admins\models\AdminAuth::have("allcontent")) {
            GlobalParams::$helper->redirect("/");
            exit;
        }
        $data = array();
        $tables = \db\JsonQuery::all("tables", "title", "ASC");

        $data['tables'] = $tables;
        return $this->render("list", $data);
    }

    public function actionAdd() {
        if (!\admins\models\AdminAuth::isRoot()) {
            GlobalParams::$helper->redirect("/");
            exit;
        }
        $data = array();
        $data['fields'] = \content\models\TableConfig::fields();

        return $this->render("add", $data);
    }

    public function actionAjaxadd() {
        if (!\admins\models\AdminAuth::isRoot()) {
            GlobalParams::$helper->redirect("/");
            exit;
        }
        $result = \content\models\TableConfig::add();
        $json = array('type' => 'success');

        if (!$result) {
            $rows = \plugcomponents\Notify::getAll();
            if (count($rows)) {
                foreach ($rows as $row) {
                    $json = array('type' => 'error', 'message' => $row['message']);
                }
            }
        }
        if ($json['type'] == "success") {
            $json['link'] = GlobalParams::$helper->link("content/tables/index");
        }
        echo json_encode($json);
        exit;
    }

    public function actionAjaxedit($name) {
        if (!\admins\models\AdminAuth::isRoot()) {
            GlobalParams::$helper->redirect("/");
            exit;
        }
        $table = \content\models\TableConfig::get($name);
        if (is_array($table)) {
            $result = \content\models\TableConfig::edit($table);
            $json = array('type' => 'success');

            if (!$result) {
                $rows = \plugcomponents\Notify::getAll();
                if (count($rows)) {
                    foreach ($rows as $row) {
                        $json = array('type' => 'error', 'message' => $row['message']);
                    }
                }
            }
            if ($json['type'] == "success") {
                $json['stop'] = 1;
                //   $json['link'] = GlobalParams::$helper->link("content/tables/index");
            }
        } else {
            $json = array('type' => 'error', 'message' => 'Таблица не найдена!');
        }
        echo json_encode($json);
        exit;
    }

    public function actionEdit($table) {
        if (!\admins\models\AdminAuth::isRoot()) {
            GlobalParams::$helper->redirect("/");
            exit;
        }
        $table = \content\models\TableConfig::get($table);
        if (is_array($table)) {
            $data = array();
            $data['table'] = $table;
            $data['fields'] = \content\models\TableConfig::fields();
            return $this->render("edit", $data);
        }
    }

    public function actionDeletefield($table, $field) {
        if (!\admins\models\AdminAuth::isRoot()) {
            GlobalParams::$helper->redirect("/");
            exit;
        }
        $table = \content\models\TableConfig::get($table);
        if (is_array($table) and isset($field) and is_string($field) > 0 and isset($table['fields'][$field])) {
            \content\models\TableConfig::deleteField($table, $field);
        }
        GlobalParams::$helper->returnback();
    }

    public function actionDelete() {

        if (!\admins\models\AdminAuth::isRoot()) {
            GlobalParams::$helper->redirect("/");
            exit;
        }
        if (isset($_POST['table']) and is_string($_POST['table'])) {
            \content\models\TableConfig::delete($_POST['table']);
        }

        GlobalParams::$helper->returnback();
    }

    public function actionField($name, $isedit = 0) {
        $field = \content\models\TableConfig::getField($name);
        if (is_array($field)) {
            if ((int) $isedit == 0) {
                $field['newname'] = "fields";
            } else {
                $field['newname'] = "newfields";
            }
            echo $this->render("field", $field);
        }
        exit;
    }

}
