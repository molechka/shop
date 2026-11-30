<?php
namespace plugcomponents;

class Csrf
{
    public function input()
    {
        $result=\yii\helpers\Html:: hiddenInput(\Yii :: $app->getRequest()->csrfParam, \Yii :: $app->getRequest()->getCsrfToken(), []);
//
  return $result;
    }
    public function get()
    {
        return   \Yii::$app->request->getCsrfToken();
    }
    public function meta()
    {
        $result=\yii\helpers\Html :: csrfMetaTags();
        return $result;
    }
}
