<ol class="breadcrumb">


    <li class="active">Все таблицы</li>
</ol>

<div class="block">
    <!-- Example Title -->
    <div class="block-title">
        <div class="block-options pull-right">
            <div class="btn-group">
                <?php
                if (\admins\models\AdminAuth::isRoot()) {
                    ?>
                    <a href="{pathadmin}content/tables/add" class="btn btn-success">Добавить таблицу</a>
                    <?php
                }
                ?>

            </div>
        </div>
        <h2>Все таблицы </h2>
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
            if (count($this->tables)) {
                foreach ($this->tables as $row) {
                    ?>
                    <tr>
                        <td><a class="btn btn-primary" href="{pathadmin}content/manage/index/<?php echo $row->name; ?>"><?php echo $row->title; ?></a></td>

                        <th>
                            <?php
                            if (\admins\models\AdminAuth::isRoot()) {
                                ?>
                                <a href="{pathadmin}content/tables/edit/<?php echo $row->name; ?>" ><i class="fa fa-pencil"></i> Управление полями</a>
                                <?php
                            }
                            ?>
                        </th>
                        <th>
                            <?php
                            if (\admins\models\AdminAuth::isRoot()) {
                                ?>
                                <form action="{pathadmin}content/tables/delete/" method="POST">
                                    <input type="hidden" name="table" value="<?php echo $row->name; ?>">
                                    <button type="submit" name="_csrf" value="<?php echo $this->_csrf; ?>"   data-msg="Вы уверены что хотите удалить таблицу <?php echo $row->name; ?> ?" class="deleteerror btn btn-danger">Удалить таблицу</button>  
                                </form>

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
