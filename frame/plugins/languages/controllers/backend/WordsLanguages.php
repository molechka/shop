<?php

namespace languages\controllers\backend;

use db\SqlDocument;
use admins\models\AdminAuth;
use blocks\models\BlocksModel;
use content\models\SqlModel;
use languages\models\WordsModel;
use languages\models\LanguagesModel;
use plugsystem\GlobalParams;
use plugsystem\models\NotifyModel;

class WordsLanguages extends \plugsystem\core\FrontendController {

    public function __construct() {
        parent::__construct();
        GlobalParams::set("nav", "languages");
        GlobalParams::set("subnav", "words");
        if (!AdminAuth::have("all")) {
            GlobalParams::$helper->redirect("index", true);
        }
    }

    public function actionIndex() {
        $offset = GlobalParams::$helper->c("paginator")->get();
        $data = array();
        $data['rows'] = SqlDocument::all("words_languages");

        return $this->render("list", $data);
    }

    public function actionAdd() {
        $data = array();
        $data['languages'] = SqlDocument::all("code_languages");
        return $this->render("add", $data);
    }

    public function actionUpdate($key) {
        $word = SqlDocument::get("words_languages", $key);

        if (is_array($word)) {
            $data = array();
            $data['word'] = $word;
            $data['word_key'] = $key;
            $data['languages'] = SqlDocument::all("code_languages");
            return $this->render("update", $data);
        }
    }

    public function actionDoUpdate($key) {
        $word = SqlDocument::get("words_languages", $key);
        if (is_array($word)) {
            WordsModel::doUpdate($word, $key);
        }
        GlobalParams::$helper->returnback();
    }

    public function actionDelete($last_id) {
        SqlDocument::delete("words_languages", $last_id);

        GlobalParams::$helper->returnback();
        exit;
    }

    public function actionDoadd() {
        $result = WordsModel::doAdd();
        if ($result) {
            GlobalParams::$helper->redirect("languages/words/index");
        } else {
            GlobalParams::$helper->returnback();
        }
    }

}
