<?php

namespace languages\models;

use db\SqlDocument;
use plugsystem\models\NotifyModel;
use plugcomponents\Notify;

class WordsModel {

    public static function doUpdate($array, $key) {
        $languages = LanguagesModel::all();

        if (count($languages)) {
            foreach ($languages as $lang) {
                if ((isset($_POST['language_' . $lang['code']]) and is_string($_POST['language_' . $lang['code']]) and strlen($_POST['language_' . $lang['code']]) > 0)) {
                    $array['language_' . $lang['code']] = $_POST['language_' . $lang['code']];
                }
            }
        }
        SqlDocument::update($array, "words_languages", $key);
        Notify::add("Успешно обновлено!");
        return true;
    }

    public static function doAdd() {
        $languages = LanguagesModel::all();
        if (count($languages) == 0) {
            Notify::add("Прежде чем добавлять фразу,вам нужно добавить языки!");

            return false;
        }
        $array = array();
        if (!(isset($_POST['word']) and is_string($_POST['word']) and ctype_alnum(str_replace(array(".", "-", "_"), '', $_POST['word'])))) {
            Notify::add("Вы не ввели ключ!");

            return false;
        }
        $_POST['word'] = strtolower($_POST['word']);
        foreach ($languages as $lang) {
            if (!(isset($_POST['language_' . $lang['code']]) and is_string($_POST['language_' . $lang['code']]) and strlen($_POST['language_' . $lang['code']]) > 0)) {
                Notify::add("Вы не ввели значения для языка(" . $lang['code'] . ")");

                return false;
            }
            $array['language_' . $lang['code']] = $_POST['language_' . $lang['code']];
        }
        $words = SqlDocument::all("words_languages");
        ;
        if (isset($words[$_POST['word']])) {
            Notify::add("Текущий ключ уже существует!");
            return false;
        }
        SqlDocument::insert($array, "words_languages", true, $_POST['word']);
        return true;
    }

}
