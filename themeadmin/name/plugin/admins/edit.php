<div class="block">
    <!-- Example Title -->
    <div class="block-title">
        <div class="block-options pull-right">
            <div class="btn-group">


            </div>
        </div>
        <h2>Изменение пароля</h2>
        <form action="{pathadmin}admins/doedit" method="POST">
            <table class="table">

                <tr>
                    <td>Новый Пароль </td>
                    <td><input type="password" value="" name="edit_password"     class="form-control" required ></td>
                </tr>
                <tr>
                    <td>Повторите новый пароль </td>
                    <td><input type="password" value="" name="edit_password_2"     class="form-control" required  ></td>
                </tr>
                <tr>
                    <td><button type="submit" class="btn btn-primary">Изменить пароль</button></td>
                <input type="hidden" name="_csrf" value="<?php echo $this->_csrf; ?>">
                </tr>
            </table>
        </form>
    </div></div>
