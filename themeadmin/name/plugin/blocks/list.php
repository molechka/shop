<ol class="breadcrumb">


    <li class="active">Все блоки</li>
</ol>
<div class="block">
    <!-- Example Title -->
    <div class="block-title">
        <div class="block-options pull-right">
            <div class="btn-group">
                <?php
                if (\admins\models\AdminAuth::have("block_create")) {
                    ?>
                    <a href="{pathadmin}blocks/add/index" class="btn btn-danger"><i class="fa fa-plus"></i>Добавить блок</a>
                    <?php
                }
                ?>
            </div>
        </div>
        <h2>Блоки</h2>

    </div>
    <!-- END Example Title -->
    <form action="{pathadmin}blocks/ops" method="POST">
        <input type="hidden" name="_csrf" value="<?php echo $this->_csrf; ?>">
        <div class="row">
            <div class="col-md-3">
                <button class="btn btn-primary" type="submit" name="op" value="enable"><i class="fa fa-eye"></i> Включить</button>
            </div>
            <div class="col-md-3">
                <button class="btn btn-primary" type="submit" name="op" value="disable"><i class="fa fa-eye-slash"></i> Выключить</button>
            </div>
            <div class="col-md-3">
                <button class="btn btn-danger" type="submit" name="op" value="delete"><i class="fa fa-remove"></i> Удалить</button>
            </div>
        </div>
        <!-- Example Content -->
        <table class="table">
            <thead>
                <tr>
                    <th><input type="checkbox" class="allcheckbox" ></th>
                    <th>Статус</th>
                    <th>Название</th>
                    <th></th>
                    <th></th>
                    <th></th>


                </tr>
            </thead>
            <tbody>
                <?php
                if (count($this->rows)) {
                    foreach ($this->rows as $row) {
                        $text = '[block' . $row->id . ']';
                        $text = htmlspecialchars($text);
                        ?>
                        <tr>
                            <td>
                                <input type="checkbox" name="ids[]" value="<?php echo $row->id; ?>">
                            </td>
                            <td>
                                <a href="{pathadmin}blocks/enable/<?php echo $row->id; ?>">
                                    <?php
                                    if ((int) $row->status == 1) {
                                        ?>
                                        <i class="fa fa-eye"></i>
                                        <?php
                                    } else {
                                        ?>
                                        <i class="fa fa-eye-slash"></i>   
                                        <?php
                                    }
                                    ?>
                                </a>    
                            </td>
                            <td><?= $row->title; ?></td>

                            <td><input type="text" class="form-control" readonly value="<?php echo $text; ?>"></td>
                            <td><a class="btn btn-primary" href="{pathadmin}blocks/update/<?= $row->id; ?>"><i class="fa fa-pencil-square-o"></i>Редактирование</a></td>
                            <td>
                                <?php
                                if (\admins\models\AdminAuth::have("block_delete")) {
                                    ?>
                                    <a class="deleteerror btn btn-primary" data-msg="Вы действительно хотите удалить?" href="{pathadmin}blocks/delete/<?= $row->id; ?>"><i class="fa fa-remove"></i></a>
                                        <?php
                                    }
                                    ?>
                            </td>

                        </tr>
                        <?php
                    }
                }
                ?>
            </tbody>
        </table>
    </form>

</div>
