<div class="block">
    <div class="block-title">
        <div class="block-options pull-right">

        </div>
        <h2><?php echo $this->form['title']; ?></h2>
    </div>

    <ul class="nav nav-tabs">
        <li ><a href="{pathadmin}forms/manage/<?php echo $this->form['id']; ?>"><i class="fa fa-envelope"></i> Сообщения</a></li>
        <li class="active"><a href="{pathadmin}forms/manage/setup/<?php echo $this->form['id']; ?>"><i class="fa fa-cog"></i> Настройки</a></li>
        <li><a href="{pathadmin}forms/manage/template/<?php echo $this->form['id']; ?>"><i class="fa fa-html"></i> Шаблон</a></li>
        <li ><a href="{pathadmin}forms/manage/templateemail/<?php echo $this->form['id']; ?>"><i class="fa fa-html"></i> Шаблон email письма</a></li>

    </ul>
    <!-- Example Content -->
    <form action="{pathadmin}forms/manage/ajaxedit/<?php echo $this->form['id']; ?>" class="ajaxsend" method="POST">
        <table class="table">

            <tr>
                <td>Тип хранения данных</td>
                <td><?php echo $this->form['type']; ?></td>
            </tr>
            <tr>
                <td>Заголовок формы(любые буквы)</td>
                <td><input type="text" name="title" class="form-control" value="<?php echo $this->form['title']; ?>" required></td>
            </tr>
            <tr>
                <td>Email для уведомлений</td>
                <td><input type="email" name="email"  class="form-control" value="<?php echo $this->form['email']; ?>" required></td>
            </tr>


            <?php
            if (\admins\models\AdminAuth::isRoot()) {
                ?>
                <tr>
                    <td colspan="2"><strong>Поля в форме</strong>:</td>
                </tr>
                <?php
                if (count($this->form['fields'])) {
                    foreach ($this->form['fields'] as $key => $field) {
                        ?>

                        <tr class="field_ajax_nid">
                            <td>Имя поля(A-z)</td>
                            <td>
                                <?php echo $key; ?>
                                <a class='btn btn-danger' href='{pathadmin}forms/manage/deletefield/<?php echo $this->form['id']; ?>/<?php echo $key; ?>'><i><i class='fa fa-remove'></i></i></a>
                            </td>
                        </tr>
                        <tr class="field_ajax_nid">
                            <td>Показывать поле в списке</td>
                            <td>
                                <input type="checkbox" name="fields[<?php echo $key; ?>][showinlist]" <?php
                                if ((int) $field['showinlist'] == 1) {
                                    echo 'checked';
                                }
                                ?> class="form-control" value="1">
                            </td>
                        </tr>
                        <tr class="field_ajax_nid">
                            <td>Показывать поле в условиях поиска</td>
                            <td>
                                <input type="checkbox" name="fields[<?php echo $key; ?>][showsearch]" <?php
                                if (isset($field['showsearch']) and (int) $field['showsearch'] == 1) {
                                    echo 'checked';
                                }
                                ?> class="form-control" value="1">
                            </td>
                        </tr>
                        <tr class="field_ajax_nid">
                            <td>Обязательное</td>
                            <td>
                                <input type="checkbox" name="fields[<?php echo $key; ?>][required]" <?php
                                if (isset($field['required']) and (int) $field['required'] == 1) {
                                    echo 'checked';
                                }
                                ?> class="form-control" value="1">
                            </td>
                        </tr>
                        <tr class="field_ajax_nid">
                            <td>Placeholder</td>
                            <td>
                                <input type="text" name="fields[<?php echo $key; ?>][placeholder]" class="form-control" value="<?php echo $field['placeholder']; ?>">
                            </td>
                        </tr>
                        <tr class="field_ajax_nid">
                            <td>Css class</td>
                            <td>
                                <input type="text" name="fields[<?php echo $key; ?>][css_class]" class="form-control" value="<?php echo $field['css_class']; ?>">
                            </td>
                        </tr>
                        <tr class="field_ajax_nid">
                            <td>Заголовок поля(любые символы)</td>
                            <td>
                                <input type="text" name="fields[<?php echo $key; ?>][title]" class="form-control" value="<?php echo $field['title']; ?>">
                            </td>
                        </tr>
                        <?php
                        if (count($field['config'])) {
                            ?>
                            <tr class="field_ajax_nid">
                                <td colspan="2">Параметры для   - <?php echo $key; ?></td>
                            </tr>
                            <?php
                            foreach ($field['config'] as $key => $config) {
                                $value = "";
                                if (isset($field['options'][$key])) {
                                    $value = $field['options'][$key];
                                }
                                ?>
                                <tr class="field_ajax_nid">
                                    <td><?php echo $config['title']; ?></td>   
                                    <td> 
                                        <?php
                                        if ($config['type'] == "text") {
                                            ?>
                                            <input name="fields[<?php echo $key; ?>][options][<?php echo $key; ?>]" type="text"  class="form-control" value="<?php echo $value; ?>">
                                            <?php
                                        } else if ($config['type'] == "int") {
                                            ?>
                                            <input name="fields[<?php echo $key; ?>[options][<?php echo $key; ?>]" type="number"  class="form-control" value="<?php echo $value; ?>" >
                                            <?php
                                        } else if ($config['type'] == "bool") {
                                            $checked = "";
                                            if (is_bool($value) and (bool) $value == true) {
                                                $checked = "checked";
                                            }
                                            ?>
                                            <input <?php echo $checked; ?> name="fields[<?php echo $key; ?>][options][<?php echo $key; ?>]" type="checkbox"  class="form-control" value="1">
                                            <?php
                                        } else if ($config['type'] == "select") {
                                            ?>
                                            <select name="fields[<?php echo $key; ?>][options][<?php echo $key; ?>]" class="form-control">
                                                <?php
                                                foreach ($config['options'] as $row) {
                                                    $selected = "";
                                                    if ((string) $row['value'] == (string) $value) {
                                                        $selected = "selected";
                                                    }
                                                    ?>
                                                    <option <?php echo $selected; ?> value="<?php echo $row['value']; ?>"><?php echo $row['title']; ?></option>
                                                    <?php
                                                }
                                                ?>
                                            </select>
                                            <?php
                                        }
                                        ?>

                                    </td> </tr>
                                <?php
                            }
                            ?>
                            <?php
                        }
                        ?>
                        <?php
                    }
                }
                ?>


                <tr class="tr_add_field">
                    <td>
                        <select class="form-control table_field" name="field" >
                            <?php
                            if (count($this->fields)) {
                                foreach ($this->fields as $field) {
                                    ?>
                                    <option value="<?php echo $field['name']; ?>"><?php echo $field['title']; ?></option>
                                    <?php
                                }
                            }
                            ?>
                        </select>
                    </td>
                    <td>


                        <a href="#" data-edit='1' data-link="<?php if ($this->form['type'] == "mysql") { ?>content/tables/field/<?php } else { ?>mg/collections/field/<?php } ?>" data-next="0" class="btn btn-success addfield"><i class="fa fa-plus"></i> поле</a>
                    </td>
                </tr>     
                <?php
            }
            ?>
            <tr><td></td>
                <td><button class="btn btn-danger "  name="_csrf" value="<?php echo $this->_csrf ?>">Редактировать</button></td>
            </tr>
        </table>
    </form>
</div>