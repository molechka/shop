<h4>Основные настройки блока</h4>

<table class="table">

    <tr>
        <td>Постфикс шаблона </td>
        <td>
            <input type="text" name="{param}[postfix_template]" value="<?php echo $this->params['postfix_template']; ?>" class="form-control"/> 
        </td>

    </tr>
</table>
<div class="row">
    <div class="col-md-4">
        <div class="widget-content themed-background-info text-light">
            <i class="fa fa-fw fa-sticky-note"></i> <strong>Подсказки</strong>
        </div> 
        <div class="block">
            <div class="block-title">
                <h2 style="text-transform: lowercase;">{action}</h2>
            </div>
            <p>заменяет на действие </p>

        </div>
        <?php
        if (count($this->table['fields'])) {
            foreach ($this->table['fields'] as $key => $field) {
                $var = '$this->document["' . $key . '_val"]';
                ?>
                <div class="block">
                    <div class="block-title">
                        <h2 style="text-transform: lowercase;"><?php echo $var; ?></h2>
                    </div>
                    <p>поле <?php echo $field['title']; ?> </p>
                    <p>тип \content\fields\<?php echo $field['type']; ?></p>
                </div>
                <?php
            }
        }
        ?>



    </div>
    <div class="col-md-8">
        <div class="widget-content themed-background text-light-op">
            <i class="fa fa-fw fa-pencil"></i> <strong><?php echo $this->path_template; ?></strong>
        </div> 
        <textarea class="form-control" rows="20" readonly="readonly"><?php echo $this->template; ?></textarea>
    </div>

</div>