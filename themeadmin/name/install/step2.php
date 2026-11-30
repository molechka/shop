<div class="row">
    <h4>Настройка mysql</h4>
    <form action="/install/step2" method="POST">

        <?php
        if (isset($this->notconnect)) {
            ?>
            <div class="alert alert-danger">
                <h2>Подключится к mysql не удалось :(</h2>
                <p>проверьте все данные которые вы ввели, и снова отправьте форму.</p>
            </div>
            <?php
        }
        ?>
        <table class="table">

            <tbody>
                <tr>
                    <td>Mysql Хост</td>
                    <td><input type="text" class="form-control" name="mysql_host" value="<?php echo $this->mysql_host; ?>" required></td>
                </tr>
                <tr>
                    <td>Mysql Имя базы</td>
                    <td><input type="text" class="form-control" name="mysql_db" value="<?php echo $this->mysql_db; ?>" required></td>
                </tr>
                <tr>
                    <td>Mysql Пользователь</td>
                    <td><input type="text" class="form-control" name="mysql_user" value="<?php echo $this->mysql_user; ?>" required></td>
                </tr>
                <tr>
                    <td>Mysql Пароль</td>
                    <td><input type="passsword" class="form-control" name="mysql_password" value="<?php echo $this->mysql_password; ?>" required></td>
                </tr>
                <tr>
                    <td></td>
                    <td><button class="btn btn-submit" type="submit" name="_csrf" value="<?php echo $this->_csrf; ?>" >Проверить данные</button></td>
                </tr>

            </tbody>
        </table>
    </form>

</div>