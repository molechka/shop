<ol class="breadcrumb">
    <li><a href="{pathadmin}content/tables/index">Все таблицы</a></li>
    <li><a href="{pathadmin}content/manage/<?php echo $this->table->name; ?>"><?php echo $this->table->title; ?></a></li>
    <li class="active">Редактирование документа</li>
</ol>
<div class="block">
    <!-- Example Title -->
    <div class="block-title">
        <div class="block-options pull-right">
            <div class="btn-group">


            </div>
        </div>
        <h2><?php echo $this->table->title; ?></h2>
    </div>
    <!-- END Example Title -->
    <?php
    if ($this->needroute) {
        ?>
        <div class="block_need_url" data-url="/content/<?php echo $this->table->name; ?>/<?php echo $this->document['last_id']; ?>"></div>
        <?php
    }
    ?>
    <!-- Example Content -->
    <form enctype="multipart/form-data" class="superjax" data-success="{pathadmin}content/manage/index/<?php echo $this->table->name; ?>" action='{pathadmin}content/manage/doupdate/<?php echo $this->table->name; ?>/<?php echo $this->id; ?>' method="POST">
        <table class="table">
            <tbody>
                <tr>
                    <td>Опубликовано</td>
                    <td><input <?php
                        if ((int) $this->document['enable'] == 1) {
                            echo 'checked';
                        }
                        ?> type="checkbox" name="enable" value="1" class="form-control" ></td>
                </tr>
                <?php
                if (count($this->row)) {
                    foreach ($this->row as $field) {
                        ?>
                        <tr>
                            <td><?php echo $field['title']; ?></td>
                            <td><?php echo $field['input']; ?></td>
                        </tr>
                        <?php
                    }
                }
                ?>


                <tr>
                    <td>Привязать действие</td>
                    <td>
                        <select class="form-control" name="action">
                            <option value="null">Нет</option>    
                            <?php
                            if (count($this->actions)) {
                                foreach ($this->actions as $action) {
                                    $selected = "";

                                    if (isset($this->document['action']['value']) and $this->document['action']['value'] == $action['value']) {
                                        $selected = "selected";
                                    }
                                    ?>
                                    <option <?php echo $selected; ?> value="<?php echo $action['value']; ?>"><?php echo $action['title']; ?></option>
                                    <?php
                                }
                            }
                            ?>
                        </select>   

                    </td>
                </tr>   
                <?php
                if (\languages\models\LanguageHelp::is()) {
                    $languages = \languages\models\LanguageHelp::getAll();
                    if (count($languages)) {
                        ?>
                        <tr>
                            <td>Язык</td>
                            <td>
                                <select name="_lng" class="form-control">
                                    <option value="all">Все языки</option>
                                    <?php
                                    foreach ($languages as $language) {
                                        $selected = "";
                                        if (isset($this->document['_lng']) and ! is_null($this->document['_lng']) and $this->document['_lng'] == $language) {
                                            $selected = "selected";
                                        }
                                        ?>
                                        <option <?php echo $selected; ?> value="<?php echo $language; ?>"><?php echo $language; ?></option>
                                        <?php
                                    }
                                    ?>
                                </select>
                            </td>
                        </tr>
                        <?php
                    }
                }
                ?>
                <?php
                if (count($this->share_templates)) {
                    foreach ($this->share_templates as $share) {
                        ?>
                        <tr>
                            <td><input type="checkbox" name="shares[]" class="form-control" value="<?php echo $share['id']; ?>"</td>  
                            <td>Опубликовать в <?php echo $share['title']; ?></td>
                        </tr>
                        <?php
                    }
                }
                ?>

                <tr>
                    <td><button type="submit" name="btnaccept" value="1" class="btn btn-warning"><i class="fa fa-floppy-o"></i> Применить</button></td>
                    <td><button type="submit" class="btn btn-warning"><i class="fa fa-floppy-o"></i> Сохранить</button></td>

                </tr>

            </tbody>
        </table>
        <?= $this->csrf; ?>
    </form>

</div>
