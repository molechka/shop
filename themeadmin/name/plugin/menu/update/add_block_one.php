<h4>Основные настройки блока</h4>

<table class="table">

    <tr>
        <td>Постфикс шаблона </td>
        <td>
            <input type="text" name="{param}[postfix_template]" value="<?php echo $this->params['postfix_template']; ?>" class="form-control"/> 
        </td>

    </tr>
</table>
<h4>Шаблон меню</h4>
<div class="row">
    <div class="col-md-4">
        <div class="widget-content themed-background-info text-light">
            <i class="fa fa-fw fa-sticky-note"></i> <strong>Подсказки</strong>
        </div> 
        <div class="block" >
            <div class="block-title">
                <h2 style="text-transform: lowercase;">$link[' children_choose'];</h2>
            </div>
            <p>статус активная подстраница или нет </p>

        </div>
        <div class="block" >
            <div class="block-title">
                <h2 style="text-transform: lowercase;">$link['choose'];</h2>
            </div>
            <p>статус активная страница или нет </p>

        </div>
        <div class="block" >
            <div class="block-title">
                <h2 style="text-transform: lowercase;">$link['target'];</h2>
            </div>
            <p>атрибут target </p>

        </div>
        <div class="block" >
            <div class="block-title">
                <h2 style="text-transform: lowercase;">$link['link'];</h2>
            </div>
            <p>собственно сама ссылка </p>

        </div>
        <div class="block" >
            <div class="block-title">
                <h2 style="text-transform: lowercase;">$link['title'];</h2>
            </div>
            <p>Название  </p>

        </div>
        <div class="block" >
            <div class="block-title">
                <h2 style="text-transform: lowercase;">$sublink['choose'];</h2>
            </div>
            <p>статус активная страница или нет </p>

        </div>
        <div class="block" >
            <div class="block-title">
                <h2 style="text-transform: lowercase;">$sublink['target'];</h2>
            </div>
            <p>атрибут target </p>

        </div>
        <div class="block" >
            <div class="block-title">
                <h2 style="text-transform: lowercase;">$sublink['link'];</h2>
            </div>
            <p>собственно сама ссылка </p>

        </div>
        <div class="block" >
            <div class="block-title">
                <h2 style="text-transform: lowercase;">$sublink['title'];</h2>
            </div>
            <p>Название  </p>

        </div>



    </div>
    <div class="col-md-8">
        <div class="row">
            <div class="widget-content themed-background text-light-op">
                <i class="fa fa-fw fa-pencil"></i> <strong><?php echo $this->path_template; ?></strong>
            </div> 
            <textarea class="form-control" rows="20" readonly="readonly"><?php echo $this->template; ?></textarea>
        </div>



    </div>

</div>