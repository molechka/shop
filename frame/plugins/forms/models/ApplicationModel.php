<?php
namespace forms\models;

use content\models\SqlModel;

class ApplicationModel
{
    public static function send()
    {
        if (!(isset($_POST['name']) and is_string($_POST['name']) and strlen($_POST['name'])>0)) {
            return array('type'=>'error','message'=>'Поле имя обязательно для заполнения!');
        }
        if (!(isset($_POST['email']) and is_string($_POST['email']) and filter_var($_POST['email'], FILTER_VALIDATE_EMAIL))) {
            return array('type'=>'error','message'=>'Поле Email обязательно для заполнения!');
        }
        if (!(isset($_POST['phone']) and is_string($_POST['phone']) and strlen($_POST['phone'])>0)) {
            return array('type'=>'error','message'=>'Поле телефон обязательно для заполнения!');
        }
        if (!(isset($_POST['date']) and is_string($_POST['date']) and (bool)strtotime($_POST['date']))) {
            return array('type'=>'error','message'=>'Поле дата обязательно для заполнения');
        }
        if (!(isset($_POST['time']) and is_string($_POST['time']) and (bool)strtotime($_POST['date']." ".$_POST['time']))) {
            return array('type'=>'error','message'=>'Поле время обязательно для заполнения');
        }
        $array=array();
        $array['email']=strtolower($_POST['email']);
        $array['name']=strip_tags($_POST['name']);
        $array['phone']=strip_tags($_POST['name']);
        if (isset($_POST['description']) and strlen($_POST['description'])) {
            $array['description']=strip_tags($_POST['description']);
        }
        $array['date']=date("Y-m-d H:i:s", strtotime($_POST['date']." ".$_POST['time']));
        SqlModel::insert($array, "application_for_record");
        return array('type'=>'success','message'=>'Ваша заявка успешно сохранена!');
    }
}
