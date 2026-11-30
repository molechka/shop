<div class="block">
    <!-- Example Title -->
    <div class="block-title">
        <div class="block-options pull-right">
            <div class="btn-group">


            </div>
        </div>
        <h2>Управление администраторами</h2>
        <form action="{pathadmin}admins/list/add" method="POST">
            <table class="table">
                <tr>
                    <td>Логин</td>
                    <td><input type="text" name="login" required  class="form-control" required></td>
                </tr>
                <tr>
                    <td>Пароль </td>
                    <td><input type="text" name="password" required   class="form-control" required></td>
                </tr>

            </table> 
            <div class="row  " style="width:97%;padding:12px; height:200px !important;overflow-y: scroll;">
                <table class="table"    >
                    <?php
                    if (count($this->access)) {
                        foreach ($this->access as $acc) {
                            ?>
                            <tr>
                                <td><?php echo $acc['title']; ?></td>
                                <td><input type="checkbox" name="access[]" value="<?php echo $acc['name']; ?>"></td>
                            </tr>
                            <?php
                        }
                    }
                    ?>    
                </table>  
            </div>
            <table class="table">
                <tr>
                    <td><button type="submit" class="btn btn-primary">Добавить</button></td>
                <input type="hidden" name="_csrf" value="<?php echo $this->_csrf; ?>">
                </tr>
            </table>
        </form>
    </div>
    <!-- END Example Title -->

    <!-- Example Content -->
    <table class="table">
        <thead>
            <tr>

                <th>Логин</th>


                <th>Доступы</th>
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
                        <td><?php echo $row['login']; ?></td>

                        <td><?php echo implode(",", $row['access']); ?></td>
                        <td><a class="btn btn-primary" href="{pathadmin}admins/list/edit/<?= $key; ?>"><i class="fa fa-pencil"></i></a></td>
                        <td>

                            <a class="deleteerror btn btn-primary" data-msg="Вы действительно хотите удалить?" href="{pathadmin}admins/list/delete/<?= $key; ?>"><i class="fa fa-remove"></i></a>

                        </td>

                    </tr>
                    <?php
                }
            }
            ?>
        </tbody>
    </table>

</div>
