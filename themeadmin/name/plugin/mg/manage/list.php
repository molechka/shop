<ol class="breadcrumb">
    <li><a href="{pathadmin}mg/collections/index">Все коллекции</a></li>

    <li class="active"><?php echo $this->collection->title; ?></li>
</ol>

<div class="well">
    <p>Страницы шаблона для <strong><?php echo $this->collection->title; ?></strong>:  <a class="btn btn-warning" href="{pathadmin}mg/template/list/<?php echo $this->collection->name; ?>">Список документов</a> или  <a class="btn btn-warning" href="{pathadmin}mg/template/one/<?php echo $this->collection->name; ?>">Отдельный документ</a> или <a class="btn btn-warning" href="{pathadmin}mg/template/rss/<?php echo $this->collection->name; ?>">rss-лента</a></p>

</div>

<?php
if ($this->needroute) {
    ?>
    <div class="block_need_url" data-url="/<?php echo $this->route; ?>/<?php echo $this->collection->name; ?>/index"></div>
    <?php
}


if (\languages\models\LanguageHelp::is()) {
    $languages = \languages\models\LanguageHelp::getAll();
    ?>
    <div class="well">
        <p><strong>Выберите язык:</strong>
            <a class="btn btn-primary <?php
            if ($this->lang == "null") {
                echo 'active';
            }
            ?>" href="{pathadmin}mg/manage/<?php echo $this->collection->name; ?>/null">Для всех</a>    
               <?php
               foreach ($languages as $lang) {
                   ?>
                <a class="btn btn-primary <?php
                if ($this->lang == $lang) {
                    echo 'active';
                }
                ?>" href="{pathadmin}mg/manage/<?php echo $this->collection->name; ?>/<?php echo $lang; ?>"><?php echo $lang; ?></a> 
                   <?php
               }
               ?></p>  
    </div>
    <?php
}
?>

<div class="block">
    <!-- Example Title -->
    <div class="block-title">
        <div class="block-options pull-right">
            <div class="btn-group">

                <a href="{pathadmin}mg/manage/add/<?php echo $this->collection->name; ?>" class="btn btn-danger"><i class="fa fa-plus"></i>Добавить</a>
            </div>
        </div>
        <h2><?php echo $this->collection->title; ?></h2>
    </div>

    <h4>Настройка выборки</h4>
    <?php ?>
    <form action='' method='GET'>
        <table class="table">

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
    <form action="{pathadmin}mg/manage/ops/<?php echo $this->collection->name; ?>" method="POST">
        <input type="hidden" name="_csrf" value="<?php echo $this->_csrf; ?>">
        <div class="row">
            <div class="col-md-3">
                <button class="btn btn-primary" type="submit" name="op" value="enable"><i class="fa fa-eye"></i> Включить</button>
            </div>
            <div class="col-md-3">
                <button class="btn btn-primary" type="submit" name="op" value="disable"><i class="fa fa-eye-slash"></i> Выключить</button>
            </div>
            <div class="col-md-3">
                <button class="btn btn-danger" type="submit" name="op" value="delete"><i class="fa fa-remove"></i> Удалить</button>
            </div>
        </div>
        <!-- Example Content -->
        <p><input type="checkbox" class="allcheckbox" ></p>


        <?php
        if (count($this->rows)) {
            foreach ($this->rows as $row) {
                ?>
                <div class="row"> 
                    <hr style="height:1px;width:100%;color:black;border-top: 1px solid #ccc;;">

                    <div class="col-md-2">
                        <input name="ids[]"   value="<?php echo $row['last_id']; ?>" type="checkbox"  >
                        <br>
                        <?php
                        if ($this->collection->sort_field == "order_last_id") {
                            ?>
                            <p>
                                <a href="{pathadmin}mg/arrows/up/<?php echo $this->collection->name; ?>/<?php echo $row["last_id"]; ?>?<?php echo http_build_query($_GET); ?>"><i class="fa fa-arrow-up" aria-hidden="true"></i></a>
                                <?php echo $row['order_last_id']; ?>
                                <a href="{pathadmin}mg/arrows/down/<?php echo $this->collection->name; ?>/<?php echo $row["last_id"]; ?>?<?php echo http_build_query($_GET); ?>"><i class="fa fa-arrow-down" aria-hidden="true"></i></a>
                            </p>
                            <?php
                        } else {
                            ?>
                            <p><?php echo $row['last_id']; ?></p>
                            <?php
                        }
                        ?>  
                    </div> 
                    <div class="col-md-1">
                        <a href="{pathadmin}mg/manage/enable/<?php echo $this->collection->name; ?>/<?php echo $row['last_id']; ?>">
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
                    </div>
                    <div class="col-md-6">
                        <?php
                        if (count($this->fields)) {
                            foreach ($this->fields as $field) {
                                ?>
                                <p><b><?php echo $field['title']; ?>:</b><?php echo $row[$field['name']]; ?></p>
                                <?php
                            }
                        }
                        ?> 
                    </div>
                    <div class="col-md-3">
                        <p><a class="btn btn-primary" href="{pathadmin}mg/manage/update/<?= $this->collection->name; ?>/<?= $row['last_id']; ?>/<?php echo $this->lang; ?>"><i class="fa fa-pencil-square-o"></i>Редактирование</a></p>
                        <p><a class="deleteerror btn btn-danger" data-msg="Вы действительно хотите удалить?" href="{pathadmin}mg/manage/delete/<?= $this->collection->name; ?>/<?= $row['last_id']; ?>"><i class="fa fa-remove"></i>Удаление</a></p>
                        <p><a class=" btn btn-danger"  href="{pathadmin}mg/manage/clone/<?= $this->collection->name; ?>/<?= $row['last_id']; ?>">Клонирование</a></p>

                    </div>
                    <hr style="height:1px;width:100%;color:black;border-top: 1px solid #ccc;;">
                </div>

                <?php
            }
        }
        ?>

    </form>
    <?php echo $this->pages; ?>
</div>
