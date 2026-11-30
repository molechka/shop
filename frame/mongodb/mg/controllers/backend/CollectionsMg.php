<?php

namespace mg\controllers\backend;

use mg\models\TableModel;
use plugsystem\GlobalParams;
use plugsystem\foradmin\UserAdmin;

class CollectionsMg extends \plugsystem\core\FrontendController {

    public function __construct() {
        parent::__construct();
        GlobalParams::set("nav", "content");
        GlobalParams::set("subnav", "collections");
    }

    function sortByTitle($a, $b) {
        return $a['title'] - $b['title'];
    }

    public function actionSelect() {
        $data = array();
        $data['fields'] = \mg\core\CollectionModel::fields();
        echo $this->render("select", $data);
        exit;
    }

    public function actionIndex() {
        if (!\admins\models\AdminAuth::have("allcontent")) {
            GlobalParams::$helper->redirect("/");
            exit;
        }
        $data = array();
        $collections = \db\JsonQuery::all("collections", "title", "ASC");

        $data['collections'] = $collections;
        return $this->render("list", $data);
    }

    public function actionAdd() {
        if (!\admins\models\AdminAuth::isRoot()) {
            GlobalParams::$helper->redirect("/");
            exit;
        }
        $data = array();
        $data['fields'] = \mg\core\CollectionModel::fields();

        return $this->render("add", $data);
    }

    public function actionAjaxadd() {
        if (!\admins\models\AdminAuth::isRoot()) {
            GlobalParams::$helper->redirect("/");
            exit;
        }
        $result = \mg\core\CollectionModel::add();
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
            $json['link'] = GlobalParams::$helper->link("mg/collections/index");
        }
        echo json_encode($json);
        exit;
    }

    public function actionAjaxedit($name) {
        if (!\admins\models\AdminAuth::isRoot()) {
            GlobalParams::$helper->redirect("/");
            exit;
        }
        $table = \mg\core\CollectionModel::get($name);
        if (is_array($table)) {
            $result = \mg\core\CollectionModel::edit($table);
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
        $table = \mg\core\CollectionModel::get($table);
        if (is_array($table)) {
            $data = array();
            $data['collection'] = $table;
            $data['fields'] = \mg\core\CollectionModel::fields();
            return $this->render("edit", $data);
        }
    }

    public function actionDeletefield($table, $field) {
        if (!\admins\models\AdminAuth::isRoot()) {
            GlobalParams::$helper->redirect("/");
            exit;
        }


        $table = \mg\core\CollectionModel::get($table);
        if (is_array($table) and isset($field) and is_string($field) > 0 and isset($table['fields'][$field])) {
            \mg\core\CollectionModel::deleteField($table, $field);
        }
        GlobalParams::$helper->returnback();
    }

    public function actionDelete($nametable) {
        if (!\admins\models\AdminAuth::isRoot()) {
            GlobalParams::$helper->redirect("/");
            exit;
        }
        \mg\core\CollectionModel::delete($nametable);
        GlobalParams::$helper->returnback();
    }

    public function actionField($name, $isedit = 0) {
        $field = \mg\core\CollectionModel::getField($name);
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
