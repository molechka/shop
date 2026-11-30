<ol class="breadcrumb">
    <li><a href="{pathadmin}mg/collections/index">Все коллекции</a></li>
    <li><a href="{pathadmin}mg/manage/<?php echo $this->collection->name; ?>"><?php echo $this->collection->title; ?></a></li>
    <li class="active">Редактирование документа</li>
</ol>
<div class="block">
    <!-- Example Title -->
    <div class="block-title">
        <div class="block-options pull-right">
            <div class="btn-group">


            </div>
        </div>
        <h2><?php echo $this->collection->title; ?></h2>
    </div>
    <!-- END Example Title -->

    <?php
    if ($this->needroute) {
        ?>
        <div class="block_need_url" data-url="/<?php echo $this->route; ?>/<?php echo $this->collection->name; ?>/<?php echo $this->document['last_id']; ?>"></div>
        <?php
    }
    ?>

    <?php
    if (\languages\models\LanguageHelp::is()) {
        $languages = \languages\models\LanguageHelp::getAll();
        ?>
        <div class="well">
            <p><strong>Выберите язык:</strong>
                <a class="btn btn-primary <?php
                if ($this->lang == "null") {
                    echo 'active';
                }
                ?>" href="{pathadmin}mg/manage/update/<?php echo $this->collection->name; ?>/<?php echo $this->document['last_id']; ?>/null">Для всех</a>    
                   <?php
                   foreach ($languages as $lang) {
                       ?>
                    <a class="btn btn-primary <?php
                    if ($this->lang == $lang) {
                        echo 'active';
                    }
                    ?>" href="{pathadmin}mg/manage/update/<?php echo $this->collection->name; ?>/<?php echo $this->document['last_id']; ?>/<?php echo $lang; ?>"><?php echo $lang; ?></a> 
                       <?php
                   }
                   ?></p>  
        </div>
        <?php
    }
    ?>
    <!-- Example Content -->
    <form enctype="multipart/form-data" class="superjax" data-success="{pathadmin}mg/manage/index/<?php echo $this->collection->name; ?>/<?php echo $this->lang; ?>" action='{pathadmin}mg/manage/doupdate/<?php echo $this->collection->name; ?>/<?php echo $this->id; ?>/<?php echo $this->lang; ?>' method="POST">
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
