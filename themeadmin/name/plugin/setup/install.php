<div class="block">
    <div class="block-title">
        <div class="block-options pull-right">

        </div>
        <h2>Настройки сайта</h2>
    </div>

    <ul class="nav nav-tabs">

        <li><a href="{pathadmin}setup/index"><i class="fa fa-envelope"></i> Meta атрибуты</a></li>
        <?php
        if (\admins\models\AdminAuth::have("setup_examples") or \admins\models\AdminAuth::have("setup_all")) {
            ?>
            <li  ><a href="{pathadmin}setup/template"><i class="fa fa-html5"></i> Шаблоны страниц</a></li>
            <?php
        }
        ?>

        <li  class="active"  ><a href="{pathadmin}setup/install"><i class="fa fa-cogs"></i> Установка шаблонов</a></li>  



    </ul>
    <form action="{pathadmin}setup/doinstall" method="POST">
        <table class="table">

            <tr>
                <td>Zip архив</td>
                <td><?php
                    $value = "";
                    $field = new content\fields\Elfinder($value, "zip");
                    echo $field->get();
                    ?></td>
            </tr>


            <tr>
                <td></td>
                <td><button type="submit" name="_csrf" value="<?php echo $this->_csrf; ?>" class="btn btn-primary">Начать установку</button></td>
            </tr>
        </table>
    </form>
</div>
