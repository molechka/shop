<ol class="breadcrumb">
    <li><a href="{pathadmin}menu/index">Список меню</a></li>
    <li><a href="{pathadmin}menu/update/<?php echo $this->menu['id']; ?>"><?php echo $this->menu['title']; ?></a></li>
    <?php
    if (isset($this->link['parent'])) {
        ?>
        <li><a href="{pathadmin}menu/update/editlink/<?php echo $this->menu['id']; ?>/<?php echo $this->link['parent']['key']; ?>/null"><?php echo $this->link['parent']['title']; ?></a></li>
        <li class="active">Редактирование ссылки</li>
        <?php
    } else {
        ?>
        <li class="active">Редактирование ссылки</li>
        <?php
    }
    ?>

</ol>
<div class="block">
    <!-- Example Title -->
    <div class="block-title">
        <div class="block-options pull-right">
            <div class="btn-group">


            </div>
        </div>
        <h2>Редактирование ссылки</h2>

    </div>
    <!-- END Example Title -->



    <form action="{pathadmin}menu/update/doeditlink/<?php echo $this->menu['id']; ?>/<?php echo $this->suffix; ?>" method="POST">
        <table class="table">
            <tr>
                <td>Название</td>
                <td><textarea class="form-control" name="title"  ><?php echo $this->link['title']; ?></textarea></td>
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
                                $selected = "";
                                if ($this->link['language'] == $lang) {
                                    $selected = "selected";
                                }
                                ?>
                                <option <?php echo $selected; ?> value="<?php echo $lang; ?>"><?php echo $lang; ?></option>   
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
                                $selected = "";
                                if ($this->link['link'] == $type['value']) {
                                    $selected = "selected";
                                }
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
                        <option <?php
                        if ($this->link['target'] == "_self") {
                            echo 'selected';
                        }
                        ?> value="_self">_self</option>
                        <option <?php
                        if ($this->link['target'] == "_blank") {
                            echo 'selected';
                        }
                        ?> value="_blank">_blank</option>
                        <option  <?php
                        if ($this->link['target'] == "_top") {
                            echo 'selected';
                        }
                        ?> value="_top">_top</option>
                        <option  <?php
                        if ($this->link['target'] == "_parent") {
                            echo 'selected';
                        }
                        ?> value="_top">_parent</option>
                    </select></td>
            </tr>
            <tr>
                <td>Ссылка</td>
                <td><input type="text" name="link" class="link_input form-control" value="<?php echo $this->link['link']; ?>"></td>
            </tr>

            <tr>
                <td></td>
                <td><button class="btn btn-primary" type="submit" name="_csrf" value="<?php echo $this->_csrf; ?>">Сохранить</button></td>

            </tr>
        </table>
    </form>
    <?php
    if (isset($this->link['childrens']) and count($this->link['childrens']) > 0) {
        ?>
        <h4>Подменю</h4>
        <table class="table">
            <?php
            if (count($this->link['childrens'])) {
                foreach ($this->link['childrens'] as $key => $link) {
                    ?>
                    <tr> 
                        <td>
                            <a href="{pathadmin}menu/arrows/up/<?php echo $this->menu['id']; ?>/<?php echo $this->id_link; ?>/<?php echo $key; ?>"><i class="fa fa-arrow-up" aria-hidden="true"></i></a>
                            <?php echo $link['sort']; ?>
                            <a href="{pathadmin}menu/arrows/down/<?php echo $this->menu['id']; ?>/<?php echo $this->id_link; ?>/<?php echo $key; ?>"><i class="fa fa-arrow-down" aria-hidden="true"></i></a>
                        </td>
                        <td><?php echo $link['title']; ?></td>
                        <td><a href="{pathadmin}menu/update/editlink/<?php echo $this->menu['id']; ?>/<?php echo $this->id_link; ?>/<?php echo $key; ?>">Редактировать</a></td>
                        <td><a href="{pathadmin}menu/update/delete/<?php echo $this->menu['id']; ?>/<?php echo $this->id_link; ?>/<?php echo $key; ?>">Удалить</a></td>
                    </tr>

                    <?php
                }
            }
            ?>
        </table>
        <?php
    }
    ?>
</div>
