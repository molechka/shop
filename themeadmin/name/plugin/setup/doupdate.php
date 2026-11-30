<div class="block">
    <div class="block-title">
        <div class="block-options pull-right">

        </div>
        <h2>Настройки сайта</h2>
    </div>


    <div class="row p-a">

        <div class="alert alert-danger">
            <p>Папка /themefrontend права должны быть 777 </p>   
            <p>Папка /themeadmin/name/ права должны быть 777 </p>  
            <p>Папка /frame/ права должны быть 777 </p>   
            <p>после успешного обновления вы должны вернуть права на место</p>
        </div>
        <p>Новая версия  <?php echo $this->version; ?></p>

        <?php
        echo $this->info;
        ?>
        <p><a href="{pathadmin}setup/startupdate" class="btn btn-primary">Начать установку</a></p>
    </div>

</div>
