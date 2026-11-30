<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/">Главная</a></li>
        <li class="breadcrumb-item active" aria-current="page">Настройки</li>
    </ol>
</nav>
<div class="row">
    <div class="col-md-6">
        <h4>Редактирование профиля</h4>
        <form action="/user/setup/save" method="POST">

            <div class="form-group">
                <label for="exampleInputName">Имя</label>
                <input type="text" name="name" required class="form-control" id="exampleInputName" value="<?php echo $this->user['name']; ?>" placeholder="Введите Имя">
            </div>
            <div class="form-group">
                <label for="exampleInputEmail1">Email</label>
                <input type="email" name="email" required  class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp"  value="<?php echo $this->user['email']; ?>" placeholder="Введите email">
                <small id="emailHelp" class="form-text text-muted">Мы будем использовать ваш email для постоянных спам-предложений. Вне зависимости от вашего мнения</small>
            </div>



            <button type="submit" class="btn btn-primary" name="_csrf" value="<?php echo $this->_csrf; ?>">Сохранить</button>
        </form>
    </div>
    <div class="col-md-6">
        <h4>Сменить пароль</h4>
        <form action="/user/setup/changepw" method="POST">



            <div class="form-group">
                <label for="exampleInputOldpass">Старый пароль</label>
                <input type="password" name="oldpassword" required class="form-control" id="exampleInputOldpass" placeholder="Введите старый пароль">
            </div>
            <div class="form-group">
                <label for="exampleInputNewpass">Новый пароль</label>
                <input type="password" name="newpassword" required class="form-control" id="exampleInputNewpass" placeholder="Введите новый пароль">
            </div>
            <div class="form-group">
                <label for="exampleInputNewpass2">Повторите пароль</label>
                <input type="password" name="newpassword2" required class="form-control" id="exampleInputNewpass2" placeholder="Повторите пароль">
            </div>


            <button type="submit" class="btn btn-primary" name="_csrf" value="<?php echo $this->_csrf; ?>">Сменить</button>
        </form>
    </div>
</div>

<div class="row">
    <div class="col-md-5">
        <h2>Адреса</h2>
        <br>
        <form action="/user/setup/doaddr" method="POST">

            <div class="row">


                <div class="col-md-8">
                    <div class="form-group">

                        <input type="text" name="addr" required  class="form-control" id="InputAddr"   placeholder="Введите адрес">
                    </div>
                </div>
                <div class="col-md-4 ">
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary " name="_csrf" value="<?php echo $this->_csrf; ?>">Добавить</button>
                    </div>
                </div>





            </div>
        </form>
        <div class="col-md-12">

            <?php
            if (count($this->addrs)) {
                ?>
                <table class="table">
                    <?php
                    foreach ($this->addrs as $row) {
                        ?>
                        <tr>
                            <td><?php echo $row['addr']; ?></td>

                            <td>
                                <?php
                                if (!($row['isdefault'] == 1)) {
                                    ?>
                                    <a href="/user/setup/addr_default/<?php echo $row['last_id']; ?>">установить адрес по умолчанию</a>
                                    <?php
                                } else {
                                    ?>
                                    адрес по умолчанию
                                    <?php
                                }
                                ?>
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                </table>
                <?php
            }
            ?>

        </div>
    </div>

    <div class="col-md-5">
        <h2>Телефоны</h2>
        <br>
        <form action="/user/setup/dophone" method="POST">

            <div class="row">


                <div class="col-md-8">
                    <div class="form-group">

                        <input type="text" name="phone" required  class="form-control" id="InputAddr"   placeholder="Введите телефон">
                    </div>
                </div>
                <div class="col-md-4 ">
                    <div class="form-group">

                        <button type="submit" class="btn btn-primary " name="_csrf" value="<?php echo $this->_csrf; ?>">Добавить</button>
                    </div>
                </div>





            </div>
        </form>
        <div class="col-md-12">

            <?php
            if (count($this->phones)) {
                ?>
                <table class="table">
                    <?php
                    foreach ($this->phones as $row) {
                        ?>
                        <tr>
                            <td><?php echo $row['phone']; ?></td>

                            <td>
                                <?php
                                if (!($row['isdefault'] == 1)) {
                                    ?>
                                    <a href="/user/setup/phone_default/<?php echo $row['last_id']; ?>">установить телефон по умолчанию</a>
                                    <?php
                                } else {
                                    ?>
                                    телефон по умолчанию
                                    <?php
                                }
                                ?>
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                </table>
                <?php
            }
            ?>

        </div>
    </div>
</div>

