
<ol class="breadcrumb">
    <li><a href="{pathadmin}content/tables/index">Все таблицы</a></li>

    <li class="active"><?php echo $this->table->title; ?></li>
</ol>

<div class="well">
    <p>Страницы шаблона для <strong><?php echo $this->table->title; ?></strong>:  <a class="btn btn-warning" href="{pathadmin}content/template/list/<?php echo $this->table->name; ?>">Список документов</a> или  <a class="btn btn-warning" href="{pathadmin}content/template/one/<?php echo $this->table->name; ?>">Отдельный документ</a> или <a class="btn btn-warning" href="{pathadmin}content/template/rss/<?php echo $this->table->name; ?>">rss-лента</a></p>

</div>
<?php
if ($this->needroute) {
    ?>
    <div class="block_need_url" data-url="/content/<?php echo $this->table->name; ?>/index"></div>
    <?php
}
?>
<div class="block">
    <!-- Example Title -->
    <div class="block-title">
        <div class="block-options pull-right">
            <div class="btn-group">

                <a href="{pathadmin}content/manage/add/<?php echo $this->table->name; ?>" class="btn btn-danger"><i class="fa fa-plus"></i>Добавить</a>
            </div>
        </div>
        <h2><?php echo $this->table->title; ?></h2>
    </div>

    <h4>Настройка выборки</h4>
    <?php
    ?>
    <form action='' method='GET'>
        <table class="table">
            <?php
            if (\languages\models\LanguageHelp::is()) {
                ?>
                <tr>
                    <td><?php ?><input name="conditions[]" <?php
                        if (isset($_GET['conditions']) and is_array($_GET['conditions']) and in_array("_lng", $_GET['conditions']) === true) {
                            echo 'checked';
                        }
                        ?> value="_lng" type="checkbox"  ></td>
                    <td>Язык</td>
                    <td>
                        равно
                    </td>
                    <td>  <select class="form-control" name="_lng">
                            <option value='null'></option>
                            <?php
                            $languages = \languages\models\LanguageHelp::getAll();
                            if (count($languages)) {
                                foreach ($languages as $language) {
                                    $selected = "";
                                    if (isset($_GET['_lng']) and is_string($_GET['_lng']) and ( $_GET['_lng'] == $language)) {
                                        $selected = "selected";
                                    }
                                    ?>
                                    <option <?php echo $selected; ?> value="<?php echo $language; ?>"><?php echo $language; ?></option>
                                    <?php
                                }
                            }
                            ?>

                        </select></td>
                </tr> 
                <?php
            }
            ?>
            <tr>
                <td><?php ?><input name="conditions[]" <?php
                    if (isset($_GET['conditions']) and is_array($_GET['conditions']) and in_array("enable", $_GET['conditions']) === true) {
                        echo 'checked';
                    }
                    ?> value="enable" type="checkbox"  ></td>
                <td>Статус</td>
                <td>
                    равно
                </td>
                <td>  <select class="form-control" name="enable">
                        <option value='null'></option>
                        <option <?php
                        if (isset($_GET['enable']) and $_GET['enable'] == "on") {
                            echo 'selected';
                        }
                        ?> value='on'>Опубликован</option>
                        <option <?php
                        if (isset($_GET['enable']) and $_GET['enable'] == "off") {
                            echo 'selected';
                        }
                        ?>  value='off'>Снят с публикации</option>
                    </select></td>
            </tr> 
            <?php
            if (count($this->fields_search)) {
                foreach ($this->fields_search as $field_name => $field) {
                    if ($field['showsearch'] == 1) {
                        ?>
                        <tr>
                            <td><?php ?><input name="conditions[]" <?php
                                if (isset($_GET['conditions']) and is_array($_GET['conditions']) and in_array($field['name'], $_GET['conditions']) === true) {
                                    echo 'checked';
                                }
                                ?> value="<?php echo $field['name']; ?>" type="checkbox"  ></td>
                            <td><?php echo $field['title']; ?></td>
                            <td>
                                <select class="form-control" name="type_<?php echo $field['name']; ?>">
                                    <option <?php
                                    if (isset($_GET['type_' . $field['name']]) and $_GET['type_' . $field['name']] == "=") {
                                        echo 'selected';
                                    }
                                    ?> value='='>Равно</option>
                                    <option <?php
                                    if (isset($_GET['type_' . $field['name']]) and $_GET['type_' . $field['name']] == "LIKE") {
                                        echo 'selected';
                                    }
                                    ?> value='LIKE'>Найти</option>
                                    <option <?php
                                    if (isset($_GET['type_' . $field['name']]) and $_GET['type_' . $field['name']] == ">=") {
                                        echo 'selected';
                                    }
                                    ?> value='>='>Больше или Равно</option>
                                    <option <?php
                                    if (isset($_GET['type_' . $field['name']]) and $_GET['type_' . $field['name']] == "<=") {
                                        echo 'selected';
                                    }
                                    ?> value='<='>Меньше или Равно</option>
                                    <option <?php
                                    if (isset($_GET['type_' . $field['name']]) and $_GET['type_' . $field['name']] == "!=") {
                                        echo 'selected';
                                    }
                                    ?> value='!='>Не равно</option>
                                </select>
                            </td>
                            <td><?php echo $field['input']; ?></td>
                        </tr>   
                        <?php
                    }
                }
            }
            ?>

        </table>
        <p class='text-center'><button class='btn btn-danger' type='submit' name='_csrf' value='<?php echo $this->_csrf ?>'>Найти</button></p>
    </form>

    <!-- END Example Title -->
    <form action="{pathadmin}content/manage/ops/<?php echo $this->table->name; ?>" method="POST">
        <input type="hidden" name="_csrf" value="<?php echo $this->_csrf; ?>">
        <div class="row">
            <!--            <div class="col-md-3">
                            <button class="btn btn-primary" type="submit" name="op" value="enable"><i class="fa fa-eye"></i> Включить</button>
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn-primary" type="submit" name="op" value="disable"><i class="fa fa-eye-slash"></i> Выключить</button>
                        </div>-->
            <div class="col-md-3">
                <button class="btn btn-danger" type="submit" name="op" value="delete"><i class="fa fa-remove"></i> Удалить</button>
            </div>
        </div>
        <!-- Example Content -->
        <table class="table">
            <thead>
                <tr>
                    <th><input type="checkbox" class="allcheckbox" ></th>
                    <th></th>
                    <th>Язык</th>
                    <th>Статус</th>
                    <?php
                    if (count($this->fields)) {
                        foreach ($this->fields as $field) {
                            ?>
                            <th><?php echo $field['title']; ?></th>
                            <?php
                        }
                    }
                    ?>

                    <th></th>
                    <th></th>


                </tr>
            </thead>
            <tbody>
                <?php
                if (count($this->rows)) {
                    foreach ($this->rows as $row) {
                        ?>
                        <tr>
                            <td>
                                <input type="checkbox" name="ids[]" value="<?php echo $row['last_id']; ?>">
                            </td>
                            <?php
                            if ($this->table->sort_field == "arrow_sort") {
                                ?>
                                <td>
                                    <a href="{pathadmin}content/arrows/up/<?php echo $this->table->name; ?>/<?php echo $row["last_id"]; ?>"><i class="fa fa-arrow-up" aria-hidden="true"></i></a>
                                    <?php echo $row['sort']; ?>
                                    <a href="{pathadmin}content/arrows/down/<?php echo $this->table->name; ?>/<?php echo $row["last_id"]; ?>"><i class="fa fa-arrow-down" aria-hidden="true"></i></a>
                                </td>
                                <?php
                            } else {
                                ?>
                                <td><?php echo $row['last_id']; ?></td>
                                <?php
                            }
                            ?>
                            <td><?php
                                if (!is_null($row['_lng'])) {
                                    echo $row['_lng'];
                                }
                                ?></td>
                            <td>
                                <a   href="{pathadmin}content/manage/enable/<?php echo $this->table->name; ?>/<?php echo $row['last_id']; ?>">
                                    <?php
                                    if ((int) $row['enable'] == 1) {
                                        ?>
                                        <i class="fa fa-eye"></i>
                                        <?php
                                    } else {
                                        ?>
                                        <i class="fa fa-eye-slash"></i>   
                                        <?php
                                    }
                                    ?>
                                </a>    
                            </td>
                            <?php
                            if (count($this->fields)) {
                                foreach ($this->fields as $field) {
                                    $val = $row[$field['name'] . "_val"];

                                    $field['obj']->_set($val);
                                    ?>
                                    <td><?php echo $field['obj']->renderValue(); ?></td>
                                    <?php
                                }
                            }
                            ?>
                            <td><a class="btn btn-primary" href="{pathadmin}content/manage/update/<?= $this->table->name; ?>/<?= $row['last_id']; ?>"><i class="fa fa-pencil-square-o"></i>Редактирование</a></td>
                            <td><a class="deleteerror btn btn-danger" data-msg="Вы действительно хотите удалить?" href="{pathadmin}content/manage/delete/<?= $this->table->name; ?>/<?= $row['last_id']; ?>"><i class="fa fa-remove"></i>Удаление</a></td>

                        </tr>
                        <?php
                    }
                }
                ?>
            </tbody>
        </table>
    </form>
    <?php echo $this->pages; ?>
</div>
