<?php

namespace languages\models;

use db\SqlDocument;
use plugsystem\models\NotifyModel;
use plugcomponents\Notify;

class LanguagesModel {

    public static $language_codes = array(
        'en' => 'English',
        'aa' => 'Afar',
        'ab' => 'Abkhazian',
        'af' => 'Afrikaans',
        'am' => 'Amharic',
        'ar' => 'Arabic',
        'as' => 'Assamese',
        'ay' => 'Aymara',
        'az' => 'Azerbaijani',
        'ba' => 'Bashkir',
        'be' => 'Byelorussian',
        'bg' => 'Bulgarian',
        'bh' => 'Bihari',
        'bi' => 'Bislama',
        'bn' => 'Bengali/Bangla',
        'bo' => 'Tibetan',
        'br' => 'Breton',
        'ca' => 'Catalan',
        'co' => 'Corsican',
        'cs' => 'Czech',
        'cy' => 'Welsh',
        'da' => 'Danish',
        'de' => 'German',
        'dz' => 'Bhutani',
        'el' => 'Greek',
        'eo' => 'Esperanto',
        'es' => 'Spanish',
        'et' => 'Estonian',
        'eu' => 'Basque',
        'fa' => 'Persian',
        'fi' => 'Finnish',
        'fj' => 'Fiji',
        'fo' => 'Faeroese',
        'fr' => 'French',
        'fy' => 'Frisian',
        'ga' => 'Irish',
        'gd' => 'Scots/Gaelic',
        'gl' => 'Galician',
        'gn' => 'Guarani',
        'gu' => 'Gujarati',
        'ha' => 'Hausa',
        'hi' => 'Hindi',
        'hr' => 'Croatian',
        'hu' => 'Hungarian',
        'hy' => 'Armenian',
        'ia' => 'Interlingua',
        'ie' => 'Interlingue',
        'ik' => 'Inupiak',
        'in' => 'Indonesian',
        'is' => 'Icelandic',
        'it' => 'Italian',
        'iw' => 'Hebrew',
        'ja' => 'Japanese',
        'ji' => 'Yiddish',
        'jw' => 'Javanese',
        'ka' => 'Georgian',
        'kk' => 'Kazakh',
        'kl' => 'Greenlandic',
        'km' => 'Cambodian',
        'kn' => 'Kannada',
        'ko' => 'Korean',
        'ks' => 'Kashmiri',
        'ku' => 'Kurdish',
        'ky' => 'Kirghiz',
        'la' => 'Latin',
        'ln' => 'Lingala',
        'lo' => 'Laothian',
        'lt' => 'Lithuanian',
        'lv' => 'Latvian/Lettish',
        'mg' => 'Malagasy',
        'mi' => 'Maori',
        'mk' => 'Macedonian',
        'ml' => 'Malayalam',
        'mn' => 'Mongolian',
        'mo' => 'Moldavian',
        'mr' => 'Marathi',
        'ms' => 'Malay',
        'mt' => 'Maltese',
        'my' => 'Burmese',
        'na' => 'Nauru',
        'ne' => 'Nepali',
        'nl' => 'Dutch',
        'no' => 'Norwegian',
        'oc' => 'Occitan',
        'om' => '(Afan)/Oromoor/Oriya',
        'pa' => 'Punjabi',
        'pl' => 'Polish',
        'ps' => 'Pashto/Pushto',
        'pt' => 'Portuguese',
        'qu' => 'Quechua',
        'rm' => 'Rhaeto-Romance',
        'rn' => 'Kirundi',
        'ro' => 'Romanian',
        'ru' => 'Russian',
        'rw' => 'Kinyarwanda',
        'sa' => 'Sanskrit',
        'sd' => 'Sindhi',
        'sg' => 'Sangro',
        'sh' => 'Serbo-Croatian',
        'si' => 'Singhalese',
        'sk' => 'Slovak',
        'sl' => 'Slovenian',
        'sm' => 'Samoan',
        'sn' => 'Shona',
        'so' => 'Somali',
        'sq' => 'Albanian',
        'sr' => 'Serbian',
        'ss' => 'Siswati',
        'st' => 'Sesotho',
        'su' => 'Sundanese',
        'sv' => 'Swedish',
        'sw' => 'Swahili',
        'ta' => 'Tamil',
        'te' => 'Tegulu',
        'tg' => 'Tajik',
        'th' => 'Thai',
        'ti' => 'Tigrinya',
        'tk' => 'Turkmen',
        'tl' => 'Tagalog',
        'tn' => 'Setswana',
        'to' => 'Tonga',
        'tr' => 'Turkish',
        'ts' => 'Tsonga',
        'tt' => 'Tatar',
        'tw' => 'Twi',
        'uk' => 'Ukrainian',
        'ur' => 'Urdu',
        'uz' => 'Uzbek',
        'vi' => 'Vietnamese',
        'vo' => 'Volapuk',
        'wo' => 'Wolof',
        'xh' => 'Xhosa',
        'yo' => 'Yoruba',
        'zh' => 'Chinese',
        'zu' => 'Zulu',
    );

    static function loadLinks() {

        $links = \plugsystem\GlobalParams::get("load_links_global");
        if (!is_array($links)) {
            $links = array();
        }

        $links[] = array(
            'href' => '#',
            'title' => 'Мультиязычность',
            'nav' => 'languages',
            'name_rule' => 'languages',
            'onlyroot' => false,
            'icon' => 'fa-language',
            'sub' => array(
                array(
                    'href' => 'languages/words/index',
                    'title' => 'Перевод фраз',
                    'nav' => 'words',
                    'name_rule' => 'languages',
                    'onlyroot' => false,
                    'icon' => 'fa-language',
                ),
                array(
                    'href' => 'languages/list/index',
                    'title' => 'Языки',
                    'nav' => 'list',
                    'name_rule' => 'languages_setup',
                    'onlyroot' => false,
                    'icon' => 'fa-cog',
                )
            )
        );


        \plugsystem\GlobalParams::set("load_links_global", $links);
    }

    static function getAdminAccess() {

        $admin_access = \plugsystem\GlobalParams::get("admin_access");
        if (!is_array($admin_access)) {
            $admin_access = array();
        }


        $admin_access['languages'] = array('name' => 'languages', "title" => "Доступ к редактированию мультиязычности");
        $admin_access['languages_setup'] = array('name' => 'languages_setup', "title" => "Доступ к настройкам мультиязычности");


        \plugsystem\GlobalParams::set("admin_access", $admin_access);
    }

    public static function setDefault($key) {



        $row = SqlDocument::get("code_languages", $key);
        if (is_array($row)) {
            $all = LanguagesModel::all();
            if (count($all)) {
                foreach ($all as $subkey => $arr) {
                    if (isset($arr['isdefault']) and $arr['isdefault'] == 1) {
                        $arr['isdefault'] = 0;
                        SqlDocument::update($arr, "code_languages", $arr);
                    }
                }
            }


            $row['isdefault'] = 1;
            SqlDocument::update($row, "code_languages", $key);
        }
    }

    public static function doAdd() {
        if (!(isset($_POST['code']) and is_string($_POST['code']) and isset(LanguagesModel::$language_codes[$_POST['code']]))) {
            Notify::add("Вы ввели неверный код языка");
            return false;
        }
        $_POST['code'] = strtolower($_POST['code']);
        $languages = SqlDocument::all("code_languages");
        $isdefault = 0;
        if (isset($_POST['isdefault'])) {
            $isdefault = 1;
        }

        if ($isdefault == 1) {
            $all = LanguagesModel::all();
            if (count($all)) {
                foreach ($all as $key => $row) {
                    if (isset($row['isdefault']) and $row['isdefault'] == 1) {
                        $row['isdefault'] = 1;
                        SqlDocument::update($row, "code_languages", $key);
                    }
                }
            }
        }

        if (count($languages)) {
            foreach ($languages as $lang) {
                if ($lang['code'] == $_POST['code']) {
                    Notify::add("Этот язык уже существует");

                    return false;
                }
            }
        }
        $insert = array();
        $insert['code'] = $_POST['code'];
        $insert['isdefault'] = $isdefault;
        SqlDocument::insert($insert, "code_languages");
        Notify::add("Язык успешно добавлен!");
    }

    public static function all() {
        return SqlDocument::all("code_languages");
    }

}
