<div class="block">
    <!-- Example Title -->
    <div class="block-title">
        <div class="block-options pull-right">
            <div class="btn-group">
                <?php
                if (\admins\models\AdminAuth::have("forms_create")) {
                    ?>
                    <a href="{pathadmin}forms/add" class="btn btn-success">Добавить форму</a>
                    <?php
                }
                ?>

            </div>
        </div>
        <h2>Все формы</h2>
    </div>
    <!-- END Example Title -->

    <!-- Example Content -->
    <table class="table">
        <thead>
            <tr>
                <th>Название</th>



                <th></th>



            </tr>
        </thead>
        <tbody>
            <?php
            if (count($this->rows)) {
                foreach ($this->rows as $row) {
                    ?>
                    <tr>
                        <td><a class="btn btn-primary" href="{pathadmin}forms/manage/<?php echo $row->id; ?>"><?php echo $row->title; ?></a></td>


                        <th>
                            <?php
                            if (\admins\models\AdminAuth::have("block_delete")) {
                                ?>
                                <form action="{pathadmin}forms/delete" method="POST">
                                    <input type="hidden" name="form_id" value="<?php echo $row->id; ?>">
                                    <button type="submit" name="_csrf" value="<?php echo $this->_csrf; ?>"   data-msg="Вы уверены что хотите удалить форму <?php echo $row->name; ?> ?" class="deleteerror btn btn-danger">Удалить форму</button>  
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
