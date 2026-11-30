<tr class="field_ajax_nid ajax_field_added">
    <td >Тип поля  - <?php echo $this->title; ?></td>
    <td><a href="#" data-id="nid" class="btn btn-danger removefieldajax"><i class="fa fa-remove"></i></a></td>
</tr>
<tr class="field_ajax_nid ajax_field_added">
    <td>Имя поля(A-z)</td>
    <td>
        <input type="hidden" name="<?php echo $this->newname; ?>[nid][type]" value="<?php echo $this->name; ?>">
        <input type="text" name="<?php echo $this->newname; ?>[nid][name]" class="form-control">
    </td>
</tr>
<tr class="field_ajax_nid ajax_field_added">
    <td>Заголовок поля(любые символы)</td>
    <td>
        <input type="text" name="<?php echo $this->newname; ?>[nid][title]" class="form-control">
    </td>
</tr>
<tr class="field_ajax_nid ajax_field_added" style="display:none;">
    <td>Порядок</td>
    <td>
        <input type="checkbox" name="<?php echo $this->newname; ?>[nid][order]" class="form-control" value="1">
    </td>
</tr>
<?php
if (\languages\models\LanguageHelp::is()) {
    ?>
    <tr class="field_ajax_nid ajax_field_added">
        <td>Мультиязычность</td>
        <td>
            <input type="checkbox" name="<?php echo $this->newname; ?>[nid][language]"  class="form-control" value="1">
        </td>
    </tr>
    <?php
}
?>
<tr class="field_ajax_nid ajax_field_added">
    <td>Показывать в списке?</td>
    <td>
        <input type="checkbox" name="<?php echo $this->newname; ?>[nid][showinlist]" class="form-control" value="1">
    </td>
</tr>
<tr class="field_ajax_nid ajax_field_added">
    <td>Показывать в условиях поиска</td>
    <td>
        <input type="checkbox" name="<?php echo $this->newname; ?>[nid][showsearch]" class="form-control" value="1">
    </td>
</tr>
<tr class="field_ajax_nid ajax_field_added">
    <td>Обязательный?</td>
    <td>
        <input type="checkbox" name="<?php echo $this->newname; ?>[nid][required]" class="form-control" value="1">
    </td>
</tr>
<tr class="field_ajax_nid ajax_field_added">
    <td>Уникальный?</td>
    <td>
        <input type="checkbox" name="<?php echo $this->newname; ?>[nid][unique]" class="form-control" value="1">
    </td>
</tr>
<?php
if (count($this->config)) {
    ?>
    <tr class="field_ajax_nid ajax_field_added">
        <td colspan="2">Параметры для   - <?php echo $this->title; ?></td>
    </tr>
    <?php
    foreach ($this->config as $key => $config) {
        ?>
        <tr class="field_ajax_nid ajax_field_added">
            <td><?php echo $config['title']; ?></td>   
            <td> 
                <?php
                if ($config['type'] == "text") {
                    ?>
                    <input name="<?php echo $this->newname; ?>[nid][options][<?php echo $key; ?>]" type="text"  class="form-control" value="">
                    <?php
                } else if ($config['type'] == "int") {
                    ?>
                    <input name="<?php echo $this->newname; ?>[nid][options][<?php echo $key; ?>]" type="number"  class="form-control" >
                    <?php
                } else if ($config['type'] == "bool") {
                    ?>
                    <input name="<?php echo $this->newname; ?>[nid][options][<?php echo $key; ?>]" type="checkbox"  class="form-control" value="1">
                    <?php
                } else if ($config['type'] == "select") {
                    ?>
                    <select name="<?php echo $this->newname; ?>[nid][options][<?php echo $key; ?>]" class="form-control">
                        <?php
                        foreach ($config['options'] as $row) {
                            ?>
                            <option value="<?php echo $row['value']; ?>"><?php echo $row['title']; ?></option>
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


