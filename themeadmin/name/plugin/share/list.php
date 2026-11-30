<ol class="breadcrumb">


    <li class="active">Авто-sharing шаблоны</li>
</ol>

<div class="block">
    <!-- Example Title -->
    <div class="block-title">
        <div class="block-options pull-right">
            <div class="btn-group">
                <?php
                if (\admins\models\AdminAuth::isRoot()) {
                    ?>
                    <a href="{pathadmin}share/add" class="btn btn-success">Добавить шаблон</a>
                    <?php
                }
                ?>

            </div>
        </div>
        <h2>Авто-sharing шаблоны</h2>
    </div>
    <!-- END Example Title -->

    <!-- Example Content -->
    <table class="table">
        <thead>
            <tr>
                <th>Название</th>



                <th></th>
                <th></th>


            </tr>
        </thead>
        <tbody>
            <?php
            if (count($this->rows)) {
                foreach ($this->rows as $key => $row) {
                    ?>
                    <tr>
                        <td><?php echo $row['title'] ?></td>

                        <th>
                            <?php
                            if (\admins\models\AdminAuth::isRoot()) {
                                ?>
                                <a href="{pathadmin}share/edit/<?php echo $key; ?>" ><i class="fa fa-pencil"></i> Редактирование</a>
                                <?php
                            }
                            ?>
                        </th>
                        <th>
                            <?php
                            if (\admins\models\AdminAuth::isRoot()) {
                                ?>
                                <a href="{pathadmin}share/delete/<?php echo $key; ?>" data-msg="Вы уверены что хотите удалить шаблон <?php echo $row['title']; ?> ?" class="deleteerror btn btn-danger">Удалить шаблон</a>
                                <?php
                            }
                            ?>
                        </th>
                    </tr>
                    <?php
                }
            }
            ?>
        </tbody>
    </table>

</div>
