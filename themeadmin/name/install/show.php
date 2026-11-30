<div class="row">
    <h4>Для завершения вы должны удалить файл.</h4>
    <p><?php echo $this->deletefile; ?></p>
    <div class="well alert alert-danger">
        <p><strong>Адрес веб-сайта</strong> <a href="http://<?php echo $_SERVER['HTTP_HOST']; ?>"><?php echo $_SERVER['HTTP_HOST']; ?></a></p>
        <p><strong>Панель управления</strong> <a href="http://<?php echo $_SERVER['HTTP_HOST']; ?>/<?php echo $this->params['adminfolder']; ?>/index"><?php echo $_SERVER['HTTP_HOST']; ?>/<?php echo $this->params['adminfolder']; ?>/index</a></p>
        <p><strong>Логин администратора</strong>:<?php echo $this->params['login']; ?></p>
        <p><strong>Пароль администратора</strong>:<?php echo $this->params['password']; ?></p>
        <p><a href="/<?php echo $this->params['adminfolder']; ?>/index" class="btn btn-success">Перейти в панель управления</a></p>
    </div>

</div>