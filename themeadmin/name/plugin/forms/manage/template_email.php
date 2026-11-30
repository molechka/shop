<div class="block">
    <div class="block-title">
        <div class="block-options pull-right">

        </div>
        <h2><?php echo $this->form['title']; ?></h2>
    </div>

    <ul class="nav nav-tabs">
        <li ><a href="{pathadmin}forms/manage/<?php echo $this->form['id']; ?>"><i class="fa fa-envelope"></i> Сообщения</a></li>
        <li ><a href="{pathadmin}forms/manage/setup/<?php echo $this->form['id']; ?>"><i class="fa fa-cog"></i> Настройки</a></li>
        <li  ><a href="{pathadmin}forms/manage/template/<?php echo $this->form['id']; ?>"><i class="fa fa-html"></i> Шаблон формы</a></li>
        <li class="active"><a href="{pathadmin}forms/manage/templateemail/<?php echo $this->form['id']; ?>"><i class="fa fa-html"></i> Шаблон email письма</a></li>
    </ul>
    <!-- Example Content -->


    <h4>Шаблон email уведомления</h4>
    <div class="row">
        <div class="col-md-4">
            <div class="widget-content themed-background-info text-light">
                <i class="fa fa-fw fa-sticky-note"></i> <strong>Подсказки</strong>
            </div> 
            <?php
            if (count($this->form['fields'])) {
                foreach ($this->form['fields'] as $key => $field) {
                    $var = '{%' . $key . '%}';
                    ?>
                    <div class="block" >
                        <div class="block-title">
                            <h2 style="text-transform: lowercase;"><?php echo $var; ?></h2>
                        </div>
                        <p>значение поля <?php echo $field['title']; ?> </p>

                    </div>
                    <?php
                }
            }
            ?>
            <div class="block" >
                <div class="block-title">
                    <h2 style="text-transform: lowercase;">{%date_register%}</h2>
                </div>
                <p>значение поля дата создания</p>

            </div>



        </div>
        <div class="col-md-8">
            <form action="{pathadmin}forms/manage/savenotify/<?php echo $this->form['id']; ?>" method="POST">
                <textarea name="notify" class="form-control tiny" rows="20" ><?php echo $this->form['notify']; ?></textarea>
                <p>&nbsp;</p>
                <p class=""><button class="btn btn-primary" type="submit" name="_csrf" value="<?php echo $this->_csrf; ?>">Сохранить </button></p>
            </form>

        </div>

    </div>
</div>
