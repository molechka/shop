<div class="block">
    <!-- Example Title -->
    <div class="block-title">
        <div class="block-options pull-right">
            <div class="btn-group">
                <?php
                if (\admins\models\AdminAuth::have("languages")) {
                    ?>
                    <a href="{pathadmin}languages/words/index" class="btn btn-success">Перевод слов</a>
                    <?php
                }
                ?>

            </div>
        </div>
        <h2>Языки</h2>
        <form action="{pathadmin}languages/list/add" method="POST">
            <table class="table">
                <tr>
                    <td>Код языка(ISO 639-1)</td>
                    <td><input type="text" name="code" length=2  class="form-control" required></td>
                    <td><input type="checkbox" name="isdefault" value="1"> По умолчанию?</td>
                    <td><button type="submit" class="btn btn-primary">Добавить</button></td>
                <input type="hidden" name="_csrf" value="<?php echo $this->_csrf; ?>">
                </tr>
            </table>
        </form>
    </div>



    <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
        <div class="panel panel-default">
            <div class="panel-heading" role="tab" id="headingOne">
                <h4 class="panel-title">
                    <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                        Как вывести выбор языка на сайте?
                    </a>
                </h4>
            </div>
            <div id="collapseOne" class="panel-collapse collapse " role="tabpanel" aria-labelledby="headingOne">
                <div class="panel-body">
                    <p>1.Вставьте в ваш главный файл шаблона( обычно это /themefrontend/main.php) следущий код вывода списка языков</p>
                    <p><textarea class="form-control" rows="10" readonly="readonly">&lt;?php $languages = \languages\models\LanguageHelp::getAll();
 $current = languages\models\LanguageHelp::get();
 if (count($languages)) { 
foreach ($languages as $language) { 
?&gt; &lt;a style=&quot;&lt;?php if ($current == $language) { echo 'background:red;'; } ?&gt;&quot; href=&quot;/&lt;?php echo $language; ?&gt;/&quot;&gt;[&lt;?php echo $language; ?&gt;]&lt;/a&gt; &lt;?php
 }
 } ?&gt; </textarea></p>
                </div>
            </div>
        </div>

        <div class="panel panel-default">
            <div class="panel-heading" role="tab" id="headingOne1">
                <h4 class="panel-title">
                    <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne1" aria-expanded="true" aria-controls="collapseOne1">
                        Как сделать чтобы язык указывался в ссылках
                    </a>
                </h4>
            </div>
            <div id="collapseOne1" class="panel-collapse collapse " role="tabpanel" aria-labelledby="headingOne1">
                <div class="panel-body">
                    <p>Для этого в ссылках используйте короткий код {lang} например /content/news заменяйте на /{lang}/content/news</p>
                </div>
            </div>
        </div>


    </div>


    <!-- END Example Title -->
    <h4>Языки</h4>
    <!-- Example Content -->

    <table class="table">
        <thead>
            <tr>

                <th>Язык</th>
                <th></th>
                <th></th>



            </tr>
        </thead>
        <tbody>
            <?php
            if (count($this->rows)) {
                foreach ($this->rows as $key => $row) {
                    ?>
                    <tr>
                        <td><?php echo $row['code']; ?></td>
                        <td>
                            <?php
                            if (!(isset($row['isdefault']) and $row['isdefault'] == 1)) {
                                ?>
                                <a href="{pathadmin}languages/list/default/<?php echo $key; ?>">Сделать по умолчанию</a>
                                <?php
                            } else {
                                ?>
                                По умолчанию
                                <?php
                            }
                            ?>
                        </td>
                        <td><a class="btn btn-primary" href="{pathadmin}languages/list/delete/<?= $key; ?>"><i class="fa fa-remove"></i></a></td>

                    </tr>
                    <?php
                }
            }
            ?>
        </tbody>
    </table>

</div>
