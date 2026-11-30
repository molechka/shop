<div class="block">
    <div class="block-title">
        <div class="block-options pull-right">

        </div>
        <h2><?php echo $this->form->title; ?></h2>
    </div>

    <ul class="nav nav-tabs">
        <li class="active"><a href="{pathadmin}forms/manage/<?php echo $this->form->id; ?>"><i class="fa fa-envelope"></i> Сообщения</a></li>



        <li><a href="{pathadmin}forms/manage/setup/<?php echo $this->form->id; ?>"><i class="fa fa-cog"></i> Настройки</a></li>
        <li><a href="{pathadmin}forms/manage/template/<?php echo $this->form->id; ?>"><i class="fa fa-html"></i> Шаблон</a></li>
        <li ><a href="{pathadmin}forms/manage/templateemail/<?php echo $this->form->id; ?>"><i class="fa fa-html"></i> Шаблон email письма</a></li>

    </ul>
    <h4>Настройка выборки</h4>
    <?php
    ?>
    <form action='' method='GET'>
        <table class="table">

            <tr>
                <td><?php ?><input name="conditions[]" <?php
                    if (isset($_GET['conditions']) and is_array($_GET['conditions']) and in_array("date", $_GET['conditions']) === true) {
                        echo 'checked';
                    }
                    ?> value="date" type="checkbox"  ></td>
                <td>Дата</td>
                <td>
                    <select class="form-control" name="type_date">
                        <option <?php
                        if (isset($_GET['type_date']) and $_GET['type_date'] == "=") {
                            echo 'selected';
                        }
                        ?> value='='>Равно</option>
                        <option <?php
                        if (isset($_GET['type_date']) and $_GET['type_date'] == "LIKE") {
                            echo 'selected';
                        }
                        ?> value='LIKE'>Найти</option>
                        <option <?php
                        if (isset($_GET['type_date']) and $_GET['type_date'] == ">=") {
                            echo 'selected';
                        }
                        ?> value='>='>Больше или Равно</option>
                        <option <?php
                        if (isset($_GET['type_date']) and $_GET['type_date'] == "<=") {
                            echo 'selected';
                        }
                        ?> value='<='>Меньше или Равно</option>
                        <option <?php
                        if (isset($_GET['type_date']) and $_GET['type_date'] == "!=") {
                            echo 'selected';
                        }
                        ?> value='!='>Не равно</option>
                    </select>
                </td>
                <td> <input type='date' name='date' class='form-control' value='<?php
                    if (isset($_GET['date'])) {
                        echo $_GET['date'];
                    }
                    ?>'</td>
            </tr> 
            <?php
            if (count($this->fields_search)) {
                foreach ($this->fields_search as $field_name => $field) {
                    if ($field['showsearch'] == 1) {
                        ?>
                        <tr>
                            <td><?php ?><input name="conditions[]" <?php
                                if (isset($_GET['conditions']) and is_array($_GET['conditions']) and in_array($field_name, $_GET['conditions']) === true) {
                                    echo 'checked';
                                }
                                ?> value="<?php echo $field_name; ?>" type="checkbox"  ></td>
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


    <form action="{pathadmin}forms/manage/ops/<?php echo $this->form->id; ?>" method="POST">
        <input type="hidden" name="_csrf" value="<?php echo $this->_csrf; ?>">
        <div class="row">

            <div class="col-md-5">
                <button class="btn btn-danger" type="submit" name="op" value="delete"><i class="fa fa-remove"></i> Удалить</button>
            </div>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th><input type="checkbox" class="allcheckbox" ></th>
                    <th>Дата</th>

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
                            <td><?php echo $row['date_create']; ?></td>
                            <?php
                            if (count($this->fields)) {
                                foreach ($this->fields as $field) {
                                    $prefix = "_val";
                                    if ($this->form->type == "mongodb") {
                                        $prefix = "";
                                    }
                                    ?>
                                    <td><?php echo $row[$field['name'] . $prefix]; ?></td>
                                    <?php
                                }
                            }
                            ?>
                            <td><a class="btn btn-primary" href="{pathadmin}forms/manage/show/<?= $this->form->id; ?>/<?= $row['last_id']; ?>">Посмотреть</a></td>
                            <td><a class="deleteerror btn btn-danger" data-msg="Вы действительно хотите удалить?" href="{pathadmin}forms/manage/delete/<?= $this->form->id; ?>/<?= $row['last_id']; ?>"><i class="fa fa-remove"></i>Удаление</a></td>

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