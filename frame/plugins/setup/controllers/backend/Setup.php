<?php

namespace setup\controllers\backend;

use plugsystem\GlobalParams;
use plugsystem\models\NotifyModel;

class Setup extends \plugsystem\core\FrontendController {

    function __construct() {
        parent::__construct();
        GlobalParams::set("nav", "setup");
    }

    public function actionTest() {
        echo 'chekc the sound';
        exit;
    }

    public function actionInstall() {
        GlobalParams::set("subnav", "install");
        $data = array();

        return $this->render("install", $data);
    }

    public function actionCheck() {
        $result = \setup\models\UpdateModel::check();
        if ($result == false) {
            NotifyModel::add("Обновлений не найдено!");
        } else {
            \plugsystem\GlobalParams::$helper->redirect("setup/doupdate/");
            exit;
        }
        GlobalParams::$helper->returnback();
    }

    public function actionDoupdate() {
        \setup\models\UpdateModel::prepare();

        $data = array();
        $data['version'] = file_get_contents(GlobalParams::getDocumentRoot() . "/files/install/version");
        $data['info'] = file_get_contents(GlobalParams::getDocumentRoot() . "/files/install/info");

        return $this->render("doupdate", $data);
    }

    public function actionStartupdate() {
        if (!\admins\models\AdminAuth::isRoot()) {
            exit;
        }
        $result = \setup\models\UpdateModel::start();
        \setup\models\UpdateModel::clear();
        if ($result) {
            GlobalParams::$helper->redirect("setup/update");
        }
        GlobalParams::$helper->returnback();
    }

    public function actionUpdate() {
        GlobalParams::set("subnav", "update");
        $data = array();
        $data['version'] = file_get_contents(GlobalParams::getDocumentRoot() . "/version");
        $data['info'] = file_get_contents(GlobalParams::getDocumentRoot() . "/info");

        return $this->render("update", $data);
    }

    public function actionDoinstall() {

        \setup\models\SetupModel::install();
        GlobalParams::$helper->returnback();
    }

    public function actionIndex() {
        if ((!\admins\models\AdminAuth::have("setup_main") and ! \admins\models\AdminAuth::have("setup_all"))) {
            \plugsystem\GlobalParams::$helper->redirect("index", true);
            exit;
        }
        GlobalParams::set("subnav", "meta");
        $data = array();
        $data['setup'] = \setup\models\SetupModel::get();
        return $this->render("index", $data);
    }

    public function actionTemplate() {
        if ((!\admins\models\AdminAuth::have("setup_examples") and ! \admins\models\AdminAuth::have("setup_all"))) {
            \plugsystem\GlobalParams::$helper->redirect("index", true);
            exit;
        }
        GlobalParams::set("subnav", "template");
        $data = array();
        $template = '<div>header</div><?php echo $this->plugin;     ?><div>footer</div>';
        $template = htmlspecialchars($template);
        $paginator = '';
        $paginator = '<div class="pagination">
    <ul class="list-unstyled list-inline">
        <?php
        if (is_array($this->prev)) {
            ?>

            <li><a href="<?= $this->prev["offset"]; ?>"><i class="fa fa-angle-left" aria-hidden="true"></i></a></li>
            <?php
        }
        ?>

        <?php
        if (count($this->prev_pages)) {
            foreach ($this->prev_pages as $arr) {
                ?>

                <li><a href="<?= $arr["offset"]; ?>"><?= $arr["page"]; ?></a></li>
                <?php
            }
        }
        ?>

        <li class="active"><a href="#"><?= $this->current_page ?></a></li>
        <?php
        if (count($this->next_pages)) {
            foreach ($this->next_pages as $arr) {
                ?>

                <li><a href="<?= $arr["offset"]; ?>"><?= $arr["page"]; ?></a></li>
                <?php
            }
        }
        ?>
        <?php
        if (is_array($this->next)) {
            ?>

            <li><a href="<?= $this->next["offset"]; ?>"><i class="fa fa-angle-right" aria-hidden="true"></i></a></li>
                    <?php
                }
                ?>


    </ul>
</div><!-- //.pagination -->';
        $data['paginator'] = htmlspecialchars($paginator);
        $data['template'] = $template;
        $data['path_template'] = GlobalParams::getDocumentRoot() . "/themefrontend/";

        return $this->render("template", $data);
    }

    public function actionSave() {
        if ((!\admins\models\AdminAuth::have("setup_main") and ! \admins\models\AdminAuth::have("setup_all"))) {
            \plugsystem\GlobalParams::$helper->redirect("index", true);
            exit;
        }
        \setup\models\SetupModel::save();
        GlobalParams::$helper->returnback();
    }

}
