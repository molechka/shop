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

                    <li class="active">Добавление слова</li>
                </ol>


            </div>
        </div>


    </div>
    <!-- END Example Title -->

    <!-- Example Content -->
    <form action="{pathadmin}languages/words/doadd" method="POST">
        <table class="table">
            <tr>
                <td>Ключ(на латинском)</td>
                <td><input type="text" class="form-control" name="word" required ></td>
            </tr>
            <?php
            if (count($this->languages) > 0) {
                foreach ($this->languages as $lang) {
                    ?>
                    <tr>
                        <td>Язык(<?php echo $lang['code']; ?>)</td>
                        <td><textarea required  name="language_<?php echo $lang['code']; ?>" class="form-control"  ></textarea></td>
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
                    <button type="submit" class="btn btn-success">Добавить</button>
                </td>
            </tr>
        </table>
    </form>

</div>
