<?php

namespace api\controllers\frontend;

class ItemsApi extends \api\models\ApiController {

    public function __construct() {

        parent::__construct(array(
            '/search/' => array(
                'params' => array(
                    'query' => 'Строка поиска(обязательный)',
                    'color' => 'Цвет',
                    'size' => 'Размеры доступные',
                    'price_from' => 'Цена ОТ',
                    'price_to' => 'Цена ДО',
                    'param' => 'Лейблы',
                ),
                'description' => 'Работает все как в интерфейсе, фильтры накладываются друг на друга, уменьшая выборку (ответ соответствует всем условиям).',
            ),
            '/create/' => array(
                'params' => array(
                    'name' => 'Название товара(обязательный)',
                    'section' => 'Категория(обязательный)',
                    'description' => 'Описание(обязательный)',
                    'color' => 'Цвет',
                    'size' => 'Размеры доступные',
                    'price' => 'Цена',
                    'params' => 'Параметры',
                    'photo' => 'Фото(base64)'
                ),
                'description' => 'Создание товара',
            ),
            '/get/' => array(
                'params' => array(
                    'id' => 'ИД товара'
                ),
                'description' => 'Получение товара',
            ),
            '/delete/' => array(
                'params' => array(
                    'id' => 'ИД товара'
                ),
                'description' => 'Удаление товара',
            ),
            '/upload_photo/' => array(
                'params' => array(
                    'id' => 'ИД товара',
                    'photo' => 'Фото товара'
                ),
                'description' => 'Загрузка фото в товар',
            ),
            '/update/' => array(
                'params' => array(
                    'id' => 'ИД товара',
                    'name' => 'Название товара(обязательный)',
                    'section' => 'Категория(обязательный)',
                    'description' => 'Описание(обязательный)',
                    'color' => 'Цвет',
                    'size' => 'Размеры доступные',
                    'price' => 'Цена',
                    'params' => 'Параметры',
                    'photo' => 'Фото(base64)'
                ),
                'description' => 'Обновление товара',
            ),
            '/select/' => array(
                'params' => array(
                    'sql_query' => 'SQL запрос select'
                ),
                'description' => 'Выполнение sql команды',
            )
        ));
    }

    public function actionSelect() {

        return \api\models\ItemsModel::select();
    }

    public function actionSearch() {

        return \api\models\ItemsModel::search();

//        if (\api\models\UserModel::isLogin()) {
//            return \api\models\AdressModel::add();
//        } else {
//            return \api\models\AnswerApi::err("/adress/add/", "token", "user_not_login", 'Токен неверный!');
//        }
    }

    public function actionCreate() {
        return \api\models\ItemsModel::create();
    }

    public function actionUpload_photo() {
        return \api\models\ItemsModel::upload_photo();
    }

    public function actionUpdate() {

        return \api\models\ItemsModel::update();
    }

    public function actionDelete() {
        return \api\models\ItemsModel::delete();
    }

    public function actionGet() {
        return \api\models\ItemsModel::get();
    }

}
