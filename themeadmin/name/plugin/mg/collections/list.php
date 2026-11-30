<ol class="breadcrumb">


    <li class="active">Все коллекции</li>
</ol>

<div class="block">
    <!-- Example Title -->
    <div class="block-title">
        <div class="block-options pull-right">
            <div class="btn-group">
                <?php
                if (\admins\models\AdminAuth::isRoot()) {
                    ?>
                    <a href="{pathadmin}mg/collections/add" class="btn btn-success">Добавить коллекцию</a>
                    <?php
                }
                ?>

            </div>
        </div>
        <h2>Все коллекции </h2>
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
            if (count($this->collections)) {
                foreach ($this->collections as $row) {
                    ?>
                    <tr>
                        <td><a class="btn btn-primary" href="{pathadmin}mg/manage/index/<?php echo $row->name; ?>"><?php echo $row->title; ?></a></td>

                        <th>
                            <?php
                            if (\admins\models\AdminAuth::isRoot()) {
                                ?>
                                <a href="{pathadmin}mg/collections/edit/<?php echo $row->name; ?>" ><i class="fa fa-pencil"></i> Управление полями</a>
                                <?php
                            }
                            ?>
                        </th>
                        <th>
                            <?php
                            if (\admins\models\AdminAuth::isRoot()) {
                                ?>
                                <a href="{pathadmin}mg/collections/delete/<?php echo $row->name; ?>" data-msg="Вы уверены что хотите удалить коллекцию <?php echo $row->name; ?> ?" class="deleteerror btn btn-danger">Удалить коллекцию</a>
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
