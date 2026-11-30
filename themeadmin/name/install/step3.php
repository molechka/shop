<div class="row">
    <h4>Установка данных</h4>
    <form action="/install/step3" method="POST" enctype="multipart/form-data">


        <table class="table">

            <tbody>
                <tr>
                    <td>Название веб-сайта</td>
                    <td><input type="text" class="form-control" name="title" value="<?php
                        if (isset($_POST['title'])) {
                            echo $_POST['title'];
                        }
                        ?>" required></td>
                </tr>
                <tr>
                    <td>Папка с админпанелью</td>
                    <td><input type="text" class="form-control" name="adminfolder" value="<?php
                        if (isset($_POST['adminfolder'])) {
                            echo $_POST['adminfolder'];
                        } else {
                            echo 'productadmin';
                        }
                        ?>" required></td>
                </tr>
                <tr>
                    <td>Логин администратора</td>
                    <td><input type="text" class="form-control" name="login" value="<?php
                        if (isset($_POST['login'])) {
                            echo $_POST['login'];
                        }
                        ?>" required></td>
                </tr>
                <tr>
                    <td>Пароль администратора</td>
                    <td><input type="text" class="form-control" name="password" value="<?php
                        if (isset($_POST['password'])) {
                            echo $_POST['password'];
                        }
                        ?>" required></td>
                </tr>
                <tr>
                    <td>Наполнение демо данными(рекомендуется)</td>
                    <td><input type="radio" class="form-control" value="demo" name="type" <?php
                        if (isset($_POST['type']) and $_POST['type'] == "demo") {
                            echo 'checked';
                        }
                        ?>  required></td>
                </tr>
                <tr>
                    <td>Чистая установка</td>
                    <td><input type="radio" class="form-control" value="developer" name="type" <?php
                        if (isset($_POST['type']) and $_POST['type'] == "developer") {
                            echo 'checked';
                        }
                        ?>   required></td>
                </tr>
                <tr>
                    <td>Файл лицензии</td>
                    <td><input type="file" name="lic" required</td>
                </tr>

                <tr>
                    <td></td>
                    <td><button class="btn btn-submit" type="submit" name="_csrf" value="<?php echo $this->_csrf; ?>" >Начать установку</button></td>
                </tr>

            </tbody>
        </table>
    </form>

</div>