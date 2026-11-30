<?php

namespace forms\controllers\backend;

use blocks\models\BlocksModel;
use content\models\SqlModel;
use plugsystem\GlobalParams;
use plugsystem\models\NotifyModel;

class ManageForms extends \plugsystem\core\FrontendController {

    function __construct() {
        parent::__construct();
        GlobalParams::set("nav", "forms");
    }

    public function actionShow($id, $message_id) {
        if ((!\admins\models\AdminAuth::have("forms_see") and ! \admins\models\AdminAuth::have("forms_" . $id))) {
            \plugcomponents\Notify::add("У вас нету доступа к просмотру форм!");
            \plugsystem\GlobalParams::$helper->returnback();
            exit;
        }
        $form = \forms\models\FormConfig::get($id);
        if (is_array($form)) {
            if ($form['type'] == "mysql") {
                $model = new \forms\models\DynamicForm($id);
            } else {
                $class = "\\mg\\core\DynamicForm";
                $model = new $class($id);
            }
            $row = $model->one($message_id);

            if (is_array($row)) {
                GlobalParams::set("subnav", "form" . $id);
                $data = array();
                $data['form'] = $form;
                $data['row'] = $row;
                if ($this->isExists($id . "_show")) {
                    return $this->render($id . "_show", $data);
                } else {
                    return $this->render($form['type'] . "_show", $data);
                }
            }
        }
    }

    public function actionDeletefield($form_id, $field) {
        if (!\admins\models\AdminAuth::isRoot()) {
            GlobalParams::$helper->returnback();
            exit;
        }
        $form = \forms\models\FormConfig::get($form_id);
        if (is_array($form) and isset($field) and is_string($field) > 0 and isset($form['fields'][$field])) {

            \forms\models\FormConfig::deleteField($form, $field);
        }
        GlobalParams::$helper->returnback();
    }

    public function actionDelete($form_id, $id_row) {
        if ((!\admins\models\AdminAuth::have("forms_see") and ! \admins\models\AdminAuth::have("forms_" . $form_id))) {
            \plugcomponents\Notify::add("У вас нету доступа к просмотру форм!");
            \plugsystem\GlobalParams::$helper->returnback();
            exit;
        }
        $form = \forms\models\FormConfig::get($form_id);
        if (is_array($form)) {
            if ($form['type'] == "mysql") {
                \db\SqlQuery::delete($form['table'], array('last_id' => $id_row));
            } else {

                \mg\MongoQuery::delete($form['table'], array('last_id' => (int) $id_row));
            }
        }
        GlobalParams::$helper->returnback();
    }

    public function actionSetup($id) {
        if ((!\admins\models\AdminAuth::have("forms_see") and ! \admins\models\AdminAuth::have("forms_" . $id))) {
            \plugcomponents\Notify::add("У вас нету доступа к просмотру форм!");
            \plugsystem\GlobalParams::$helper->returnback();
            exit;
        }
        $form = \forms\models\FormConfig::get($id);
        if (is_array($form)) {
            GlobalParams::set("subnav", "form" . $id);
            $data = array();
            $data['form'] = $form;
            if ($form['type'] == "mysql") {

                $data['fields'] = \content\models\TableConfig::fields();
            } else {
                $data['fields'] = \mg\core\CollectionModel::fields();
            }


            return $this->render("setup", $data);
        }
    }

    public function actionOps($id) {
        if ((!\admins\models\AdminAuth::have("forms_see") and ! \admins\models\AdminAuth::have("forms_" . $id))) {
            \plugcomponents\Notify::add("У вас нету доступа к просмотру форм!");
            \plugsystem\GlobalParams::$helper->returnback();
            exit;
        }
        $form = \forms\models\FormConfig::get($id);
        $_POST['op'] = "delete";

        if (is_array($form)) {
            if (isset($form['type']) and $form['type'] == "mongodb") {
                \mg\core\RowModel::run_multioperations($form['table']);
            } else {

                \content\models\RowModel::run_multioperations($form['table']);
            }
        }
        GlobalParams::$helper->returnback();
    }

    public function actionSavenotify($id) {
        if ((!\admins\models\AdminAuth::have("forms_see") and ! \admins\models\AdminAuth::have("forms_" . $id))) {
            \plugcomponents\Notify::add("У вас нету доступа к просмотру форм!");
            \plugsystem\GlobalParams::$helper->returnback();
            exit;
        }
        $form = \forms\models\FormConfig::get($id);
        if (is_array($form)) {
            \forms\models\FormConfig::saveNotify($form);
        }
        GlobalParams::$helper->returnback();
    }

    public function actionTemplateemail($id) {
        if ((!\admins\models\AdminAuth::have("forms_see") and ! \admins\models\AdminAuth::have("forms_" . $id))) {
            \plugcomponents\Notify::add("У вас нету доступа к просмотру форм!");
            \plugsystem\GlobalParams::$helper->returnback();
            exit;
        }
        $form = \forms\models\FormConfig::get($id);
        if (is_array($form)) {
            GlobalParams::set("subnav", "form" . $id);
            $data = array();
            $data['form'] = $form;
            $template_fields = "";
            if (count($form['fields'])) {

                foreach ($form['fields'] as $field_name => $field) {
                    $template_fields .= '<p><strong>' . $field['title'] . '</strong>:{%' . $field_name . '_input%}</p>';
                }
                $template_fields = '<form action="/forms/send/a<?php echo $this->form["id"];
                ?>">' . $template_fields . '<p><button type="submit" name="_csrf" value="<?php echo $this->_csrf; ?>">Отправить</button></p></form>';
            }
            $data['template'] = htmlspecialchars($template_fields);
            $data['path_fields'] = GlobalParams::getDocumentRoot() . "/themefrontend/fields/";
            $data['path_template'] = GlobalParams::getDocumentRoot() . "/themefrontend/plugin/forms/form" . $id . ".php";
            return $this->render("template_email", $data);
        }
    }

    public function actionTemplate($id) {
        if ((!\admins\models\AdminAuth::have("forms_see") and ! \admins\models\AdminAuth::have("forms_" . $id))) {
            \plugcomponents\Notify::add("У вас нету доступа к просмотру форм!");
            \plugsystem\GlobalParams::$helper->returnback();
            exit;
        }
        $form = \forms\models\FormConfig::get($id);
        if (is_array($form)) {
            GlobalParams::set("subnav", "form" . $id);
            $data = array();
            $data['form'] = $form;
            $template_fields = "";
            $template_fields2 = "";
            if (count($form['fields'])) {

                foreach ($form['fields'] as $field_name => $field) {
                    $template_fields2 .= '<p><strong>' . $field['title'] . '</strong>:<input type="text" name="' . $field_name . '"></p>';
                }
                $template_fields2 = '<form class="formsend" method="POST" action="/forms/send/<?php echo $this->form["id"]; ?>"><div class="row notify"></div>' . $template_fields2 . '<p><button type="submit" name="_csrf" value="<?php echo $this->_csrf; ?>">Отправить</button></p></form>';
            }

            if (count($form['fields'])) {

                foreach ($form['fields'] as $field_name => $field) {
                    $template_fields .= '<p><strong>' . $field['title'] . '</strong>:{%' . $field_name . '_input%}</p>';
                }
                $template_fields = '<form class="formsend" method="POST" action="/forms/send/<?php echo $this->form["id"]; ?>"><div class="row notify"></div>' . $template_fields . '<p><button type="submit" name="_csrf" value="<?php echo $this->_csrf; ?>">Отправить</button></p></form>';
            }

            $data['template'] = htmlspecialchars($template_fields);
            $data['template2'] = htmlspecialchars($template_fields2);
            if ($form['type'] == "mysql") {
                $data['path_fields'] = GlobalParams::getDocumentRoot() . "/themefrontend/fields/";
            } else {
                $data['path_fields'] = GlobalParams::getDocumentRoot() . "/themefrontend/plugin/mg/fields/";
            }
            $data['path_template'] = GlobalParams::getDocumentRoot() . "/themefrontend/plugin/forms/form" . $id . ".php";
            return $this->render("template", $data);
        }
    }

    public function actionAjaxedit($id) {

        if ((!\admins\models\AdminAuth::have("forms_see") and ! \admins\models\AdminAuth::have("forms_" . $form_id))) {
            $json = array('type' => 'error', 'message' => 'У вас нет доступа!');
            echo json_encode($json);
            exit;
        }
        $form = \forms\models\FormConfig::get((int) $id);
        if (is_array($form)) {
            $result = \forms\models\FormConfig::edit($form);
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
            $json = array('type' => 'error', 'message' => 'Форма не найдена!');
        }
        echo json_encode($json);
        exit;
    }

    public function actionIndex($id) {
        if ((!\admins\models\AdminAuth::have("forms_see") and ! \admins\models\AdminAuth::have("forms_" . $id))) {
            \plugcomponents\Notify::add("У вас нету доступа к просмотру форм!");
            \plugsystem\GlobalParams::$helper->returnback();
            exit;
        }
        $form = \forms\models\FormConfig::get($id);
        if (is_array($form)) {
            GlobalParams::set("subnav", "form" . $id);

            $offset = GlobalParams::$helper->c("paginator")->get();
            if ($form['type'] == "mysql") {
                $model = new \forms\models\DynamicForm((int) $form['id']);
            } else {
                $dynamic_class = "\\mg\\core\\DynamicForm";
                $model = new $dynamic_class((int) $form['id']);
            }
            $form = $model->getForm();
            $model->setCondition();
            if (isset($on_page) and is_string($on_page) and $on_page == "all") {
                $data = $model->all();

                $data['pages'] = "";
            } else {
                if (!(isset($on_page) and is_numeric($on_page) and (int) $on_page > 0)) {
                    $on_page = 20;
                }
                $model->offset($offset);
                $model->limit($on_page);

                $data = $model->all();
                $data['pages'] = GlobalParams::$helper->c("paginator")->show($data['count'], $offset, $on_page);
            }

            $data['fields'] = $model->getFieldsinList();
            $data['fields_search'] = $model->getFieldsSearch();

            $data['form'] = $form;
            if ($this->isExists($id . "_list")) {
                return $this->render($id . "_list", $data);
            } else {
                return $this->render("list", $data);
            }
        }
    }

}
