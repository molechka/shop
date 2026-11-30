<?php

namespace menu\controllers\backend;

use blocks\models\BlocksModel;
use content\models\SqlModel;
use plugsystem\GlobalParams;
use plugsystem\models\NotifyModel;

class UpdateMenu extends \plugsystem\core\FrontendController {

    function __construct() {
        parent::__construct();
        GlobalParams::set("nav", "menu");
    }

    public function actionIndex($id) {
        if ((!\admins\models\AdminAuth::have("menu_see") and ! \admins\models\AdminAuth::have("menu_" . $id))) {
            \plugsystem\GlobalParams::$helper->redirect("index", true);
            exit;
        }
        $menu = \menu\models\MenuModel::get($id);

        if (is_array($menu)) {
            GlobalParams::set("subnav", "menu" . $id);
            $data = array();
            $data['menu'] = $menu;
            $data['types'] = \menu\models\MenuModel::loadTypes();

            return $this->render("edit", $data);
        }
    }

    public function actionTemplate($id) {
        if ((!\admins\models\AdminAuth::have("menu_see") and ! \admins\models\AdminAuth::have("menu_" . $id))) {
            \plugsystem\GlobalParams::$helper->redirect("index", true);
            exit;
        }
        $menu = \menu\models\MenuModel::get($id);
        if (is_array($menu)) {
            GlobalParams::set("subnav", "menu" . $id);
            $data = array();
            $data['menu'] = $menu;
            $template = "";
            $template = '<div class="menu">
    <?php
    if (count($this->links)) {
        foreach ($this->links as $link) {
            if (isset($link["childrens"])) {
                ?><li class="<?php
                if ($link["choose"]) {
                    echo "active";
                }
                ?>">
                    <a href="<?php echo $link["link"]; ?>" target="<?php echo $link["target"]; ?>"><?php echo $link["title"]; ?></a>
                    <br>
                    <ul>
                        <?php foreach ($link["childrens"] as $sublink) { ?> <?php ?>
                            <li class="<?php
                            if ($sublink["choose"]) {
                                echo "active";
                            }
                            ?>"><a href="<?php echo $sublink["link"]; ?>" target="<?php echo $sublink["target"]; ?>"><?php echo $sublink["title"]; ?></a></li><?php } ?></ul></li> 

            <?php }
        else {
                ?>
                <li class="<?php
                if ($link["choose"]) {
                    echo "active";
                }
                ?>">  <a href="<?php echo $link["link"]; ?>" target="<?php echo $link["target"]; ?>"><?php echo $link["title"]; ?></a></li>
                    <?php
                }
            }
    } ?>
</div>

';

            $template = htmlspecialchars($template);
            $data['template'] = $template;
            $data['path_template'] = GlobalParams::getDocumentRoot() . "/themefrontend/plugin/menu/menu" . $id . ".php";

            return $this->render("template", $data);
        }
    }

    public function actionDoedit($id) {
        if ((!\admins\models\AdminAuth::have("menu_see") and ! \admins\models\AdminAuth::have("menu_" . $id))) {
            \plugsystem\GlobalParams::$helper->redirect("index", true);
            exit;
        }
        $menu = \menu\models\MenuModel::get($id);
        if (is_array($menu)) {
            \menu\models\MenuModel::edit($menu);
        }
    }

    public function actionAdd($id) {
        if ((!\admins\models\AdminAuth::have("menu_see") and ! \admins\models\AdminAuth::have("menu_" . $id))) {
            \plugsystem\GlobalParams::$helper->redirect("index", true);
            exit;
        }
        $menu = \menu\models\MenuModel::get($id);
        if (is_array($menu)) {
            $result = \menu\models\MenuModel::addLink($menu);
            GlobalParams::$helper->returnback();
        }
    }

    public function actionEditlink($id_menu, $id_link, $sub_id = "null") {
        if ((!\admins\models\AdminAuth::have("menu_see") and ! \admins\models\AdminAuth::have("menu_" . $id_menu))) {
            \plugsystem\GlobalParams::$helper->redirect("index", true);
            exit;
        }
        $menu = \menu\models\MenuModel::get($id_menu);
        if (is_array($menu)) {
            GlobalParams::set("subnav", "menu" . $id_menu);
            $link = \menu\models\MenuModel::getLink($menu, $id_link, $sub_id);

            if (is_array($link)) {
                $data = array();
                $data['link'] = $link;
                $data['suffix'] = $id_link . "/" . $sub_id;
                $data['id_link'] = $id_link;
                $data['types'] = \menu\models\MenuModel::loadTypes();
                $data['menu'] = $menu;
                return $this->render("edit_link", $data);
            }
        }
    }

    public function actionDelete($id_menu, $id_link, $sub_id = "null") {
        if ((!\admins\models\AdminAuth::have("menu_see") and ! \admins\models\AdminAuth::have("menu_" . $id_menu))) {
            \plugsystem\GlobalParams::$helper->redirect("index", true);
            exit;
        }
        $menu = \menu\models\MenuModel::get($id_menu);
        if (is_array($menu)) {

            $link = \menu\models\MenuModel::getLink($menu, $id_link, $sub_id);

            \menu\models\MenuModel::deleteLink($menu, (int) $id_link, $sub_id, $link);
        }
        GlobalParams::$helper->returnback();
    }

    public function actionDoeditlink($id_menu, $id_link, $sub_id = "null") {
        if ((!\admins\models\AdminAuth::have("menu_see") and ! \admins\models\AdminAuth::have("menu_" . $id_menu))) {
            \plugsystem\GlobalParams::$helper->redirect("index", true);
            exit;
        }
        $menu = \menu\models\MenuModel::get($id_menu);
        if (is_array($menu)) {

            $link = \menu\models\MenuModel::getLink($menu, $id_link, $sub_id);

            \menu\models\MenuModel::saveLink($menu, (int) $id_link, $sub_id, $link);
        }
        GlobalParams::$helper->returnback();
    }

}
