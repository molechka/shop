<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/">Главная</a></li>
        <li class="breadcrumb-item active" aria-current="page">Регистрация</li>
    </ol>
</nav>
<div class="row">
    <div class="col-md-6">

        <form action="/user/register/doit" method="POST">

            <div class="form-group">
                <label for="exampleInputName">Имя</label>
                <input type="text" name="name" required class="form-control" id="exampleInputName" placeholder="Введите Имя">
            </div>
            <div class="form-group">
                <label for="exampleInputEmail1">Email</label>
                <input type="email" name="email" required  class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Введите email">
                <small id="emailHelp" class="form-text text-muted">Мы будем использовать ваш email для постоянных спам-предложений.Вне зависимости от вашего мнения</small>
            </div>
            <div class="form-group">
                <label for="exampleInputPassword1">Пароль</label>
                <input type="password" name="password" required class="form-control" id="exampleInputPassword1" placeholder="Введите пароль">
            </div>
            <div class="form-group">
                <label for="exampleInputPassword2">Пароль</label>
                <input type="password" name="password2" required class="form-control" id="exampleInputPassword2" placeholder="Повторите пароль">
            </div>

            <button type="submit" class="btn btn-primary" name="_csrf" value="<?php echo $this->_csrf; ?>">Зарегистрироваться</button>
        </form>
    </div>
    <div class="col-md-6">
        <div class="alert alert-danger">
            [block32]
        </div>
    </div>
</div>

