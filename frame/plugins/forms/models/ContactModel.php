<?php

namespace  forms\models;

use content\models\SqlModel;

class ContactModel
{
    public static function send()
    {
        if (!(isset($_POST['name']) and is_string($_POST['name']) and strlen($_POST['name'])>0)) {
            return array('type'=>'error','message'=>'Поле имя обязательно для заполнения!');
        }

        if (!(isset($_POST['email']) and filter_var($_POST['email'], FILTER_VALIDATE_EMAIL))) {
            return array('type'=>'error','message'=>'Поле email обязательно для заполнения!');
        }



        if (!(isset($_POST['message']) and is_string($_POST['message']) and strlen($_POST['message'])>0)) {
            return array('type'=>'error','message'=>'Поле сообщение обязательно для заполнения!');
        }

        $array=array();
        $array['name']=strip_tags($_POST['name']);
        $array['email']=strip_tags($_POST['email']);
        $array['date']=date("Y-m-d H:i:s");

        $array['message']=strip_tags($_POST['message']);
        SqlModel::insert($array, "messages");
        return array('type'=>'success','message'=>'Ваше сообщение успешно отправлено!');
    }
}
