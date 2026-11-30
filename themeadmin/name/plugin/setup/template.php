<div class="block">
    <div class="block-title">
        <div class="block-options pull-right">

        </div>
        <h2>Настройки сайта</h2>
    </div>

    <ul class="nav nav-tabs">
        <?php
        if (\admins\models\AdminAuth::have("setup_main") or \admins\models\AdminAuth::have("setup_all")) {
            ?>
            <li  ><a href="{pathadmin}setup/index"><i class="fa fa-envelope"></i> Главная страница</a></li>
            <?php
        }
        ?>
        <li class="active"><a href="{pathadmin}setup/template"><i class="fa fa-html5"></i> Шаблоны страниц</a></li>
        <?php
        if (admins\models\AdminAuth::isRoot()) {
            ?>
            <li  ><a href="{pathadmin}setup/install"><i class="fa fa-cogs"></i> Установка шаблонов</a></li>  
            <?php
        }
        ?>

    </ul>
    <div class="row">
        <div class="col-md-4">
            <div class="widget-content themed-background-info text-light">
                <i class="fa fa-fw fa-sticky-note"></i> <strong>Подсказки</strong>
            </div> 
            <div class="block">
                <div class="block-title">
                    <h2 style="text-transform: lowercase;">$this->plugin;</h2>
                </div>
                <p>переменная отвечающая за область контента</p>

            </div>



        </div>
        <div class="col-md-8">
            <div class="widget-content themed-background text-light-op">
                <i class="fa fa-fw fa-pencil"></i> <strong><?php echo $this->path_template; ?>/main.php</strong>
            </div> 
            <textarea class="form-control" rows="20" readonly="readonly"><?php echo $this->template; ?></textarea>
        </div>

    </div>
    <div class="row">
        <div class="col-md-4">
            <div class="widget-content themed-background-info text-light">
                <i class="fa fa-fw fa-sticky-note"></i> <strong>Подсказки</strong>
            </div> 




        </div>
        <div class="col-md-8">
            <div class="widget-content themed-background text-light-op">
                <i class="fa fa-fw fa-pencil"></i> <strong><?php echo $this->path_template; ?>/404.php</strong>
            </div> 
            <textarea class="form-control" rows="20" readonly="readonly">404</textarea>
        </div>

    </div>


    <div class="row">
        <div class="col-md-4">
            <div class="widget-content themed-background-info text-light">
                <i class="fa fa-fw fa-sticky-note"></i> <strong>Подсказки</strong>
            </div> 
            <div class="block">
                <div class="block-title">
                    <h2 style="text-transform: lowercase;">$this->prev['offset'];</h2>
                </div>
                <p>URL ссылка на предыдущую страницу</p>

            </div>

            <div class="block">
                <div class="block-title">
                    <h2 style="text-transform: lowercase;">$this->prev_pages;</h2>
                </div>
                <p>массив содержащий предыдущие страницы</p>

            </div>

            <div class="block">
                <div class="block-title">
                    <h2 style="text-transform: lowercase;">$this->prev_pages[0]['offset'];</h2>
                </div>
                <p>URL ссылка на предыщую страницу первого элемента</p>

            </div>
            <div class="block">
                <div class="block-title">
                    <h2 style="text-transform: lowercase;">$this->prev_pages[0]['page'];</h2>
                </div>
                <p>номер страницы  первого элемента предыдущей страницы</p>

            </div>
            <div class="block">
                <div class="block-title">
                    <h2 style="text-transform: lowercase;">$this->current_page;</h2>
                </div>
                <p>номер текущей страницы</p>

            </div>
            <div class="block">
                <div class="block-title">
                    <h2 style="text-transform: lowercase;">$this->next['offset'];</h2>
                </div>
                <p>URL ссылка на следущую страницу</p>

            </div>
            <div class="block">
                <div class="block-title">
                    <h2 style="text-transform: lowercase;">$this->next_pages;</h2>
                </div>
                <p>массив содержащий следущие страницы</p>

            </div>

            <div class="block">
                <div class="block-title">
                    <h2 style="text-transform: lowercase;">$this->next_pages[0]['offset'];</h2>
                </div>
                <p>URL ссылка на следущую страницу первого элемента</p>

            </div>
            <div class="block">
                <div class="block-title">
                    <h2 style="text-transform: lowercase;">$this->next_pages[0]['page'];</h2>
                </div>
                <p>номер страницы  первого элемента следущей страницы</p>

            </div>



        </div>
        <div class="col-md-8">
            <div class="widget-content themed-background text-light-op">
                <i class="fa fa-fw fa-pencil"></i> <strong><?php echo $this->path_template; ?>/paginator.php</strong>
            </div> 
            <textarea class="form-control" rows="20" readonly="readonly"><?php echo $this->paginator; ?></textarea>
        </div>

    </div>

</div>
