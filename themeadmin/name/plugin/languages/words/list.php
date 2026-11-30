<div class="block">
    <!-- Example Title -->
    <div class="block-title">
        <div class="block-options pull-right">
            <div class="btn-group">
                <ol class="breadcrumb">
                    <li><a href="{pathadmin}index">Главная</a></li>
                    <?php
                    if (\admins\models\AdminAuth::have("languages_setup")) {
                        ?>
                        <li><a href="{pathadmin}languages/list/index">Управление языками</a></li>
                        <?php
                    }
                    ?>
                    <li class="active">Перевод слов</li>
                </ol>


            </div>
        </div>

        <a class="btn btn-primary" href="{pathadmin}languages/words/add">Добавить новую фразу</a>
    </div>
    <!-- END Example Title -->

    <!-- Example Content -->

    <table class="table">
        <thead>
            <tr>

                <th>Фраза</th>
                <th></th>
                <th>Использование</th>
                <th></th>
                <th></th>



            </tr>
        </thead>
        <tbody>
            <?php
            if (count($this->rows)) {
                foreach ($this->rows as $key => $row) {
                    $text = '<?php echo \languages\models\LanguageHelp::word("' . $key . '"); ?>';
                    $text = htmlspecialchars($text);
                    ?>
                    <tr>
                        <td>{<?php echo $key; ?>}</td>
                        <td><?php echo htmlspecialchars($row['language_ru']); ?></td>
                        <td><input type="text" class="form-control" readonly value="<?php echo $text; ?>"></td>
                        <td><a class="btn btn-primary" href="{pathadmin}languages/words/update/<?= $key; ?>"><i class="fa fa-pencil-square-o"></i>Редактирование</a></td>
                        <td><a class="btn btn-primary" href="{pathadmin}languages/words/delete/<?= $key; ?>"><i class="fa fa-remove"></i></a></td>
                    </tr>
                    <?php
                }
            }
            ?>
        </tbody>
    </table>

</div>
