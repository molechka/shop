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
        <li  class="active"  ><a href="{pathadmin}setup/update"><i class="fa fa-cogs"></i> Обновления</a></li>  
        <li  class="active"  ><a href="{pathadmin}setup/install"><i class="fa fa-cogs"></i> Установка шаблонов</a></li>  



    </ul>
    <div class="row p-a">
        <p><a href="{pathadmin}setup/check" class="btn btn-danger">Проверить обновления</a></p>
        <p>Текущая версия <?php echo $this->version; ?></p>
        <?php
        echo $this->info;
        ?>
    </div>

</div>
