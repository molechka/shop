<?php

namespace admins\models;

use db\SqlDocument;

use plugsystem\models\NotifyModel;

class RulesModel
{
    public static function add()
    {
        $name=null;
        if (isset($_POST['name']) and is_string($_POST['name'])) {
            $allowed = array(".", "-", "_");
            if (strlen($_POST['name'])>=3  and strlen($_POST['name'])<16 and ctype_alnum(str_replace($allowed, '', $_POST['name']))) {
                $name=$_POST['name'];
            }
        }
        if (is_null($name)) {
            NotifyModel::add("Вы не указали имя!");
            return false;
        }
        if (!(isset($_POST['title']) and is_string($_POST['title']) and strlen($_POST['title'])>0)) {
            NotifyModel::add("Вы не указали заголовок!");
            return false;
        }
        $res=MongoDocument::all("admin_access", "name", $name);
        if (count($res)>0) {
            NotifyModel::add("Поле с указанным именем уже существует");
            return false;
        }
        $array=array();
        $array['title']=strip_tags($_POST['title']);
        $array['name']=$name;
        SqlDocument::insert($array, "admin_access");
        NotifyModel::add("Операция успешно выполнена!");
        return true;
    }
}
