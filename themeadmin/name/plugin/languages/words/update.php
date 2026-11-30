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
                    <li><a href="{pathadmin}languages/words/index">Перевод слов</a></li>

                    <li class="active">Обновление слова</li>
                </ol>


            </div>
        </div>


    </div>
    <!-- END Example Title -->

    <!-- Example Content -->
    <form action="{pathadmin}languages/words/doupdate/<?php echo $this->word_key; ?>" method="POST">
        <table class="table">
            <tr>
                <td>Ключ</td>
                <td><input type="text" disabled readonly class="form-control" value="<?php echo $this->word_key; ?>"></td>
            </tr>
            <tr>
                <td>Обычное использование</td>
                <?php
                $text = '<?php echo \languages\models\LanguageHelp::word("' . $this->word_key . '"); ?>';
                $text = htmlspecialchars($text);
                ?>
                <td><input type="text" class="form-control" readonly value="<?php echo $text; ?>"></td>

            </tr>
            <tr>
                <td>С параметрами(%0%,%1%,%2%)</td>
                <?php
                $text = '<?php echo \languages\models\LanguageHelp::word("' . $this->word_key . '",array("hello","dva","tree")); ?>';
                $text = htmlspecialchars($text);
                ?>
                <td><input type="text" class="form-control" readonly value="<?php echo $text; ?>"></td>

            </tr>


            <?php
            if (count($this->languages) > 0) {
                foreach ($this->languages as $lang) {
                    ?>
                    <tr>
                        <td>Язык(<?php echo $lang['code']; ?>)</td>
                        <td><textarea required  name="language_<?php echo $lang['code']; ?>" class="form-control"  ><?php
                                if (isset($this->word['language_' . $lang['code']])) {
                                    echo $this->word['language_' . $lang['code']];
                                }
                                ?></textarea></td>
                    </tr>
                    <?php
                }
            }
            ?>
            <tr>
                <td>
                    <input type="hidden" name="_csrf" value="<?php echo $this->_csrf; ?>">
                </td>
                <td>
                    <button type="submit" class="btn btn-success">Редактирование</button>
                </td>
            </tr>
        </table>
    </form>

</div>
