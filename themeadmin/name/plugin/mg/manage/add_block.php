<h4>Основные настройки блока</h4>
<table class="table">
    <tr>
        <td>Вызов с динамическими параметрами</td>
        <td><textarea class="form-control" readonly >[block{"id": <?php echo $this->block['id']; ?>,"fields":{"category":{"type":"=","value":"1"}}}] 
            </textarea></td>
    </tr>
    <tr>
        <td>Постфикс шаблона </td>
        <td>
            <input type="text" name="{param}[postfix_template]" value="<?php echo $this->params['postfix_template']; ?>" class="form-control"/> 
        </td>

    </tr>

</table>
<div class="row">
    <div class="col-md-4">
        <div class="widget-content themed-background-info text-light">
            <i class="fa fa-fw fa-sticky-note"></i> <strong>Подсказки</strong>
        </div> 
        <?php
        if (count($this->table['fields'])) {
            foreach ($this->table['fields'] as $key => $field) {
                $var = '$row["' . $key . '_val"]';
                ?>
                <div class="block">
                    <div class="block-title">
                        <h2 style="text-transform: lowercase;"><?php echo $var; ?></h2>
                    </div>
                    <p>поле <?php echo $field['title']; ?> </p>
                    <p>тип \content\fields\<?php echo $field['type']; ?></p>
                </div>
                <?php
            }
        }
        ?>



    </div>
    <div class="col-md-8">
        <div class="widget-content themed-background text-light-op">
            <i class="fa fa-fw fa-pencil"></i> <strong><?php echo $this->path_template; ?></strong>
        </div> 
        <textarea class="form-control" rows="20" readonly="readonly"><?php echo $this->template; ?></textarea>
    </div>

</div>
<h4>Настройка сортировки</h4>
<table class="table">
    <tr>
        <td>Сортировать по полю (<?php echo $this->params['order_field']; ?>)</td>
        <td>
            <select name="{param}[order_field]" class="form-control">
                <option value="arrow_sort">позиции</option> 
                <?php
                if (count($this->fields)) {
                    foreach ($this->fields as $name => $field) {
                        $selected = "";

                        if (isset($this->params['order_field']) and $this->params['order_field'] == $field['name']) {
                            $selected = "selected";
                        }
                        ?>
                        <option <?php echo $selected; ?> value="<?php echo $field['name']; ?>"><?php echo $field['title'] ?></option> 
                        <?php
                    }
                }
                ?>


            </select>
        </td>

    </tr>
    <tr>
        <td>Тип сортировки </td>
        <td>
            <select name="{param}[order_type]" class="form-control">
                <option <?php
                if (isset($this->paramss['order_type']) and $this->paramss['order_type'] == "asc") {
                    echo "selected";
                }
                ?> value="asc">По возрастанию</option> 
                <option <?php
                if (isset($this->paramss['order_type']) and $this->paramss['order_type'] == "desc") {
                    echo "selected";
                }
                ?> value="desc">По убыванию</option> 



            </select>
        </td>

    </tr>

</table>
<h4>Настройка выборки</h4>
<table class="table">
    <tr>
        <td><input name="{param}[conditions][]" <?php
            if (isset($this->params['conditions']) and is_array($this->params['conditions']) and in_array("table_limit", $this->params['conditions']) === true) {
                echo 'checked';
            }
            ?> value="table_limit" type="checkbox"  ></td>
        <td>Максимальное число строк(limit) </td>
        <td></td>

        <td><input type="number" value="<?php
            if (isset($this->params['table_limit'])) {
                echo $this->params['table_limit'];
            }
            ?>" class="form-control" name="{param}[table_limit]"></td>
    </tr>   
    <?php
    if (count($this->fields)) {
        foreach ($this->fields as $field_name => $field) {
            if ($field['showsearch'] == 1) {
                ?>
                <tr>
                    <td><?php
                ?><input name="{param}[conditions][]" <?php
                        if (isset($this->params['conditions']) and is_array($this->params['conditions']) and in_array($field['name'], $this->params['conditions']) === true) {
                            echo 'checked';
                        }
                        ?> value="<?php echo $field['name']; ?>" type="checkbox"  ></td>
                    <td><?php echo $field['title']; ?></td>
                    <td> 
                        <select class="form-control" name="{param}[type_<?php echo $field['name']; ?>]">
                            <option <?php
                            if (isset($this->params['fields'][$field['name']]['type']) and $this->params['fields'][$field['name']]['type'] == "=") {
                                echo 'selected';
                            }
                            ?> value='='>Равно</option>
                            <option <?php
                            if (isset($this->params['fields'][$field['name']]['type']) and $this->params['fields'][$field['name']]['type'] == "LIKE") {
                                echo 'selected';
                            }
                            ?> value='LIKE'>Найти</option>
                            <option <?php
                            if (isset($this->params['fields'][$field['name']]['type']) and $this->params['fields'][$field['name']]['type'] == ">=") {
                                echo 'selected';
                            }
                            ?> value='>='>Больше или Равно</option>
                            <option <?php
                            if (isset($this->params['fields'][$field['name']]['type']) and $this->params['fields'][$field['name']]['type'] == "<=") {
                                echo 'selected';
                            }
                            ?> value='<='>Меньше или Равно</option>
                            <option <?php
                            if (isset($this->params['fields'][$field['name']]['type']) and $this->params['fields'][$field['name']]['type'] == "!=") {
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