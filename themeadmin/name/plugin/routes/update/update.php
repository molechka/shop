<ol class="breadcrumb">
    <li><a href="{pathadmin}routes/index">SEO</a></li>
    <li class="active">Редактирование ссылки</li>
</ol>
<div class="block">
    <!-- Example Title -->
    <div class="block-title">
        <div class="block-options pull-right">
            <div class="btn-group">


            </div>
        </div>
        <h2>Отредактировать ссылку</h2>
    </div>
    <div class="row well">
        <p>Для роутинга используется https://github.com/klein/klein.php</p>
        <p>[id] числовые значения от 0 до 9</p>
        <p>{id} текст </p>
    </div>
    <!-- END Example Title -->
    <?php
    ?>


    <!-- Example Content -->
    <form enctype="multipart/form-data" action='{pathadmin}routes/update/doupdate/<?php echo $this->route->id; ?>' method="POST">
        <table class="table">
            <tbody>
                <tr>
                    <td>старая ссылка </td>
                    <td><input type="text" name="old_link" class="form-control"  required value="<?php echo $this->route->old_url; ?>">
                    </td>
                </tr>
                <tr>
                    <td>новая  ссылка </td>
                    <td><input type="text" name="new_link" class="form-control"  required value="<?php echo $this->route->new_url; ?>">
                    </td>
                </tr>

                <tr>
                    <td>meta title </td>
                    <td><input type="text" name="meta_title" class="form-control"  required value="<?php echo $this->route->title; ?>">
                    </td>
                </tr>

                <tr>
                    <td>meta description </td>
                    <td><textarea class="form-control " required name="meta_description"   rows=10><?php echo $this->route->meta_description; ?></textarea>
                    </td>
                </tr>
                <tr>
                    <td>meta keywords </td>
                    <td><textarea class="form-control " required name="meta_keywords"  rows=10><?php echo $this->route->meta_keywords; ?></textarea>
                    </td>
                </tr>
                <?php
                if (\languages\models\LanguageHelp::is()) {
                    $languages = \languages\models\LanguageHelp::getAll();
                    foreach ($languages as $lang) {
                        $title = "";
                        $meta_description = "";
                        $meta_keywords = "";
                        if (isset($this->langs[$lang]['title'])) {
                            $title = $this->langs[$lang]['title'];
                        }
                        if (isset($this->langs[$lang]['meta_keywords'])) {
                            $meta_keywords = $this->langs[$lang]['meta_keywords'];
                        }
                        if (isset($this->langs[$lang]['meta_description'])) {
                            $meta_description = $this->langs[$lang]['meta_description'];
                        }
                        ?>
                        <tr>
                            <td>meta title (<?php echo $lang; ?>) </td>
                            <td><input type="text" name="meta_title_<?php echo $lang; ?>" class="form-control"  required value="<?php echo $title; ?>">
                            </td>
                        </tr>

                        <tr>
                            <td>meta description (<?php echo $lang; ?>)  </td>
                            <td><textarea class="form-control " required name="meta_description_<?php echo $lang; ?>"  rows=10><?php echo $meta_description; ?></textarea>
                            </td>
                        </tr>
                        <tr>
                            <td>meta keywords (<?php echo $lang; ?>)  </td>
                            <td><textarea class="form-control " required name="meta_keywords_<?php echo $lang; ?>"   rows=10><?php echo $meta_keywords; ?></textarea>
                            </td>
                        </tr>
                        <?php
                    }
                }
                ?>






                <tr>
                    <td></td>
                    <td><button type="submit" class="btn btn-warning"><i class="fa fa-floppy-o"></i> Изменить ссылку</button></td>

                </tr>

            </tbody>
        </table>
        <input type="hidden" name="_csrf" value="<?php echo $this->_csrf; ?>">

    </form>

</div>
