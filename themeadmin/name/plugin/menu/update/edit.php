<ol class="breadcrumb">
    <li><a href="{pathadmin}menu/index">Список меню</a></li>
    <li class="active"><?php echo $this->menu['title']; ?></li>
</ol>
<div class="block">
    <!-- Example Title -->
    <div class="block-title">
        <div class="block-options pull-right">
            <div class="btn-group">


            </div>
        </div>
        <h2><?php echo $this->menu['title']; ?></h2>

    </div>
    <ul class="nav nav-tabs">
        <li class="active"><a href="{pathadmin}menu/update/<?php echo $this->menu['id']; ?>">  Редактирование</i> </a></li>
        <li><a href="{pathadmin}menu/update/template/<?php echo $this->menu['id']; ?>"><i class="fa fa-html"></i> Шаблон</a></li>


    </ul>
    <!-- END Example Title -->

    <form action="{pathadmin}menu/update/doedit/<?php echo $this->menu['id']; ?>" method="POST">
        <table class="table">
            <tr>
                <td>Код для встраивания в шаблон</td>
                <td><textarea class="form-control" readonly>[menu<?php echo $this->menu['id']; ?>]</textarea></td>
            </tr>
            <tr>
                <td>Название меню</td> 
                <td><input type="text" name="title" class="form-control" required value="<?php echo $this->menu['title']; ?>"  ></td>
            </tr>
            <tr>
                <td>Опубликован?</td>
                <td>
                    <input type="checkbox" name="status" value="1" class="form-control" <?php
                    if ($this->menu['status'] == 1) {
                        echo 'checked';
                    }
                    ?>>
                </td>
            </tr>
            <tr>
                <td></td> 
                <td><button type="submit" class="btn btn-danger" name="_csrf" value="<?php echo $this->_csrf; ?> ">Редактировать меню</button></td>
            </tr>
        </table>
    </form>

    <h4>Пункты меню</h4>

    <form action="{pathadmin}menu/update/add/<?php echo $this->menu['id']; ?>" method="POST">
        <table class="table">
            <tr>
                <td>Название</td>
                <td><textarea class="form-control" name="title"></textarea></td>
            </tr>
            <?php
            if (languages\models\LanguageHelp::is()) {
                $languages = languages\models\LanguageHelp::getAll();
                ?>
                <tr>
                    <td>Язык</td>
                    <td>
                        <select class="form-control" name="language">
                            <option value="null">Все языки</option>
                            <?php
                            foreach ($languages as $lang) {
                                ?>
                                <option value="<?php echo $lang; ?>"><?php echo $lang; ?></option>   
                                <?php
                            }
                            ?>
                        </select>
                    </td>
                </tr>
                <?php
            }
            ?>
            <tr>
                <td>Тип</td>
                <td><select data-target=".link_input" class="value_to_edit form-control">
                        <option value="null">Не выбрано</option>
                        <?php
                        if (count($this->types)) {
                            foreach ($this->types as $type) {
                                ?>
                                <option value="<?php echo $type['value']; ?>"><?php echo $type['title']; ?></option>
                                <?php
                            }
                        }
                        ?>

                    </select></td>
            </tr>
            <tr>
                <td>target <a href="http://htmlbook.ru/html/a/target" target="_blank"><i class="fa fa-question-circle"></i></a></td>
                <td><select name="target" class="form-control">
                        <option value="_self">_self</option>
                        <option value="_blank">_blank</option>
                        <option value="_top">_parent</option>
                    </select></td>
            </tr>
            <tr>
                <td>Ссылка</td>
                <td><input type="text" name="link" class="link_input form-control" value=""></td>
            </tr>
            <tr>
                <td>Родитель</td>
                <td><select name="parent" class=" form-control">
                        <option value="null">Не выбрано</option>
                        <?php
                        if (count($this->menu['links'])) {
                            foreach ($this->menu['links'] as $key => $link) {
                                ?>
                                <option value="<?php echo $key; ?>"><?php echo $link['title']; ?></option>
                                <?php
                            }
                        }
                        ?>

                    </select></td>
            </tr>
            <tr>
                <td></td>
                <td><button class="btn btn-primary" type="submit" name="_csrf" value="<?php echo $this->_csrf; ?>">Добавить</button></td>

            </tr>
        </table>
    </form>
    <table class="table">
        <?php
        if (count($this->menu['links'])) {
            foreach ($this->menu['links'] as $key => $link) {
                $language = "";
                if (isset($link['language']) and $link['language'] != "null") {
                    $language = "{" . $link['language'] . "}";
                }
                ?>
                <tr> 
                    <td>
                        <a href="{pathadmin}menu/arrows/up/<?php echo $this->menu['id']; ?>/<?php echo $key; ?>/null"><i class="fa fa-arrow-up" aria-hidden="true"></i></a>
                        <?php echo $link['sort']; ?>
                        <a href="{pathadmin}menu/arrows/down/<?php echo $this->menu['id']; ?>/<?php echo $key; ?>/null"><i class="fa fa-arrow-down" aria-hidden="true"></i></a>
                    </td>
                    <td></td>
                    <td><?php echo $link['title']; ?></td>
                    <td><?php echo $language; ?></td>
                    <td><a href="{pathadmin}menu/update/editlink/<?php echo $this->menu['id']; ?>/<?php echo $key; ?>/null">Редактировать</a></td>
                    <td><a href="{pathadmin}menu/update/delete/<?php echo $this->menu['id']; ?>/<?php echo $key; ?>/null">Удалить</a></td>

                </tr>

                <?php
                if (count($link['childrens'])) {
                    ?>
                    <tr>
                        <td colspan="5">Подменю:</td>
                    </tr>
                    <?php
                    foreach ($link['childrens'] as $subkey => $children) {
                        ?>
                        <tr> 
                            <td></td>
                            <td>
                                <a href="{pathadmin}menu/arrows/up/<?php echo $this->menu['id']; ?>/<?php echo $key; ?>/<?php echo $subkey; ?>"><i class="fa fa-arrow-up" aria-hidden="true"></i></a>
                                <?php echo $children['sort']; ?>
                                <a href="{pathadmin}menu/arrows/down/<?php echo $this->menu['id']; ?>/<?php echo $key; ?>/<?php echo $subkey; ?>"><i class="fa fa-arrow-down" aria-hidden="true"></i></a>
                            </td>
                            <td><?php echo $children['title']; ?></td>
                            <td><a href="{pathadmin}menu/update/editlink/<?php echo $this->menu['id']; ?>/<?php echo $key; ?>/<?php echo $subkey; ?>">Редактировать</a></td>
                            <td><a href="{pathadmin}menu/update/delete/<?php echo $this->menu['id']; ?>/<?php echo $key; ?>/<?php echo $subkey; ?>">Удалить</a></td>
                        </tr>
                        <?php
                    }
                }
            }
        }
        ?>
    </table>

</div>
