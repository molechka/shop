<ol class="breadcrumb">
    <li><a href="{pathadmin}params/index">Все параметры</a></li>
    <li><a href="{pathadmin}params/manage/<?php echo $this->param['name']; ?>"><?php echo $this->param['title']; ?></a></li>
    <li class="active">Редактирование</li>
</ol>
<div class="block">

    <!-- Example Title -->
    <?php
    if (file_exists($this->controller->path($this->param['name'] . "_head.php"))) {
        echo $this->controller->render($this->param['name'] . "_head.php", array());
    } else {
        ?>

        <div class="block-title">
            <div class="block-options pull-right">
                <div class="btn-group">


                </div>
            </div>
            <h2><?php echo $this->param['title']; ?></h2>

        </div>
        <?php
    }
    ?>

    <!-- END Example Title -->

    <!-- Example Content -->
    <form method="POST" action="{pathadmin}params/manage/doupdate/<?php echo $this->param['name']; ?>/<?php echo $this->last_id; ?>">
        <table class="table">

            <tbody>
                <?php
                foreach ($this->param['fields'] as $namefield => $field) {
                    $class = "\\content\\fields\\" . $field['type'];


                    $value = "";
                    if (isset($field['value'])) {
                        $value = $field['value'];
                    }
                    $onefield = new $class($value, $namefield);
                    ?>
                    <tr>
                        <td><?php echo $field['title']; ?></td>
                        <td><?php echo $onefield->get(); ?></td>
                    </tr>
                    <?php
                }
                ?>
                <tr>
                    <td><input type="hidden" name="_csrf" value="<?php echo $this->_csrf; ?>"></td>
                    <td><input class="btn btn-danger" type="submit" value="Обновить данные"></td>
                </tr>
            </tbody>
        </table>
    </form>

</div>
