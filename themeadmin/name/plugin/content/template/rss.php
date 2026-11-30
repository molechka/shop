<ol class="breadcrumb">
    <li><a href="{pathadmin}content/tables/index">Все таблицы</a></li>
    <li><a href="{pathadmin}content/manage/<?php echo $this->table['name']; ?>"><?php echo $this->table['title']; ?></a></li>
    <li class="active">Шаблон rss лента</li>
</ol>

<div class="block">
    <!-- Example Title -->
    <div class="block-title">

        <h2>Шаблон rss лента </h2>
    </div>
    <!-- END Example Title -->

    <div class="well alert alert-warning">
        <p>Адрес rss ленты</p>
        <p>http://<?php echo $_SERVER['HTTP_HOST']; ?>/content/rss/<?php echo $this->table['name']; ?></p>

        <?php
        if (\languages\models\LanguageHelp::is()) {
            $languages = \languages\models\LanguageHelp::getAll();
            foreach ($languages as $lang) {
                ?>
                <p>http://<?php echo $_SERVER['HTTP_HOST']; ?>/<?php echo $lang; ?>/content/rss/<?php echo $this->table['name']; ?></p>
                <?php
            }
        }
        ?>

    </div>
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

</div>
