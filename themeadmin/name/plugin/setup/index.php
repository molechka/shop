<div class="block">
    <div class="block-title">
        <div class="block-options pull-right">

        </div>
        <h2>Настройки сайта</h2>
    </div>

    <ul class="nav nav-tabs">

        <li class="active"><a href="{pathadmin}setup/index"><i class="fa fa-envelope"></i> Meta атрибуты</a></li>
        <?php
        if (\admins\models\AdminAuth::have("setup_examples") or \admins\models\AdminAuth::have("setup_all")) {
            ?>
            <li  ><a href="{pathadmin}setup/template"><i class="fa fa-html5"></i> Шаблоны страниц</a></li>
            <?php
        }
        ?>
        <?php
        if (admins\models\AdminAuth::isRoot()) {
            ?>
            <li  ><a href="{pathadmin}setup/install"><i class="fa fa-cogs"></i> Установка шаблонов</a></li>  
            <?php
        }
        ?>


    </ul>
    <form action="{pathadmin}setup/save" method="POST">

        <?php
        if (\languages\models\LanguageHelp::is()) {
            ?>
            <h4>Мультиязычность</h4>
            <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                <?php
                $languages = \languages\models\LanguageHelp::getAll();
                foreach ($languages as $lang) {

                    $title = "";
                    $meta_description = "";
                    $meta_keywords = "";
                    if (isset($this->setup['langs'][$lang]['title'])) {
                        $title = $this->setup['langs'][$lang]['title'];
                    }
                    if (isset($this->setup['langs'][$lang]['meta_description'])) {
                        $meta_description = $this->setup['langs'][$lang]['meta_description'];
                    }
                    if (isset($this->setup['langs'][$lang]['meta_keywords'])) {
                        $meta_keywords = $this->setup['langs'][$lang]['meta_keywords'];
                    }
                    ?>
                    <div class="panel panel-default">
                        <div class="panel-heading" role="tab" id="heading<?php echo $lang; ?>">
                            <h4 class="panel-title">
                                <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse<?php echo $lang; ?>" aria-expanded="true" aria-controls="collapse<?php echo $lang; ?>">
                                    Язык <?php echo $lang; ?>
                                </a>
                            </h4>
                        </div>
                        <div id="collapse<?php echo $lang; ?>" class="panel-collapse collapse " role="tabpanel" aria-labelledby="heading<?php echo $lang; ?>">
                            <div class="panel-body">
                                <table class="table">
                                    <tr>
                                        <td>meta-title главной страницы</td>
                                        <td><input class="form-control" type="text" name="title_<?php echo $lang; ?>" required value="<?php echo $title; ?>"></td>
                                    </tr>
                                    <tr>
                                        <td>Meta keywords</td>
                                        <td><textarea name="meta_keywords_<?php echo $lang; ?>" class="form-control" rows="2"><?php echo $meta_keywords; ?></textarea></td>
                                    </tr>
                                    <tr>
                                        <td>Meta description</td>
                                        <td><textarea name="meta_description_<?php echo $lang; ?>" class="form-control" rows="2"><?php echo $meta_description; ?></textarea></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    <?php
                }
                ?>




            </div>
            <?php
        }
        ?>

        <table class="table">
            <tr>
                <td>meta-title главной страницы</td>
                <td><input class="form-control" type="text" name="title" required value="<?php echo $this->setup['title']; ?>"></td>
            </tr>
            <tr>
                <td>Meta keywords</td>
                <td><textarea name="meta_keywords" class="form-control" rows="2"><?php echo $this->setup['meta_keywords']; ?></textarea></td>
            </tr>
            <tr>
                <td>Meta description</td>
                <td><textarea name="meta_description" class="form-control" rows="2"><?php echo $this->setup['meta_description']; ?></textarea></td>
            </tr>
            <tr>
                <td>Контент на главной</td>
                <td><textarea name="html" class="form-control tiny" ><?php echo $this->setup['html']; ?></textarea></td>
            </tr>
            <tr>
                <td>Код для счетчиков</td>
                <td><textarea name="footer" class="form-control" ><?php echo $this->setup['footer']; ?></textarea></td>
            </tr>

            <tr>
                <td></td>
                <td><button type="submit" name="_csrf" value="<?php echo $this->_csrf; ?>" class="btn btn-primary">Сохранить</button></td>
            </tr>
        </table>
    </form>
</div>
