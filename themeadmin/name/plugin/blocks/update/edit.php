<ol class="breadcrumb">

    <li><a href="{pathadmin}blocks/index">Все блоки</a></li>
    <li class="active"><?php echo $this->block['title']; ?></li>
</ol>
<div class="block">
    <!-- Example Title -->
    <div class="block-title">
        <div class="block-options pull-right">
            <div class="btn-group">


            </div>
        </div>
        <h2><?php echo $this->block['title']; ?></h2>

    </div>
    <!-- END Example Title -->
    <form action="{pathadmin}blocks/update/ajaxedit/<?php echo $this->block['id']; ?>" class="ajaxsend" method="POST">
        <!-- Example Content -->
        <table class="table">
            <tr>
                <td>Код для вставки</td>
                <td><textarea class="form-control " readonly="readonly">[block<?php echo $this->block['id']; ?>]</textarea></td>
            </tr>
            <tr>
                <td>Название блока</td>
                <td><input type='text' name='title' class='form-control' value="<?php echo $this->block['title']; ?>" required></td>
            </tr>
            <tr>
                <td>Опубликован?</td>
                <td><input type='checkbox' name='status' class='form-control' value="1" <?php
                    if ($this->block['status'] == 1) {
                        echo 'checked';
                    }
                    ?>  ></td>
            </tr>
            <tr>
                <td>Тип</td>
                <td><select class='form-control choosetype' name='type'>
                        <option    value='html'>Показывать HTML </option>
                        <?php
                        if (count($this->types)) {
                            foreach ($this->types as $type) {
                                $selected = "";
                                if ($this->block['type'] == $type['id']) {
                                    $selected = "selected";
                                }
                                ?>
                                <option <?php echo $selected; ?>   value='<?php echo $type['id'] ?>'><?php echo $type['title']; ?></option> 
                                <?php
                            }
                        }
                        ?>
                    </select></td>
            </tr>
            <tr class='field_html' <?php if ($this->block['type'] != "html") { ?> style="display:none;" <?php } ?>>
                <td>HTML</td>
                <td><textarea class='form-control tiny' name="html"><?php echo $this->block['html']; ?></textarea></td>
            </tr>
            <?php
            if (languages\models\LanguageHelp::is()) {
                $languages = languages\models\LanguageHelp::getAll();
                if (count($languages)) {
                    foreach ($languages as $lang) {
                        ?>
                        <tr class='field_html' <?php if ($this->block['type'] != "html") { ?> style="display:none;" <?php } ?>>
                            <td>HTML(<?php echo $lang; ?>)</td>
                            <td><textarea class='form-control tiny' name="html_<?php echo $lang; ?>"><?php echo $this->block['html_' . $lang]; ?></textarea></td>
                        </tr>
                        <?php
                    }
                }
            }
            ?>

        </table>
        <div class=' field_others' <?php if ($this->block['type'] == "html") { ?> style="display:none;" <?php } ?>>
            <?php
            echo $this->block['typehtml'];
            ?>
        </div>
        <table class="table">
            <tr>
                <td><button type="submit" name="_csrf" value="<?php echo $this->_csrf; ?>" class="btn btn-primary" >Редактировать блок</button></td>
            </tr>
        </table>
    </form>
</div>
