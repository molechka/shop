<div class="row">
    <p>Благодарим вас за выбор Контенто. </p>
</div>

<div class="row">
    <h4>Проверка прав доступа.</h4>
    <table class="table">
        <thead>
            <tr>
                <th>Директория</th>
                <th>Текущие права</th>
                <th>Требуемые</th>
                <th>Результат</th>
            </tr>   
        </thead>
        <tbody>
            <?php
            if (count($this->file_perms)) {
                foreach ($this->file_perms as $arr) {
                    ?>
                    <tr class="<?php if ((string) $arr['type'] == "0775") { ?>success<?php } else { ?>danger<?php } ?>">
                        <td><?php echo $arr['file']; ?></td>
                        <td><?php echo $arr['type']; ?></td>
                        <td>0775</td>
                        <td><?php if ($arr['good']) { ?><button class="btn btn-success">Успех</button><?php } else { ?> <button class="btn btn-danger">Ошибка</button><?php } ?></td>
                    </tr>   
                    <?php
                }
            }
            ?>
        </tbody>
    </table>
    <h4>Проверка установленных расширений</h4>
    <table class="table">
        <?php
        if (!$this->iscurl) {
            ?>
            <tr class="danger">
                <td>curl</td>
                <td>не установлено</td>
                <td><a target="_blank" href="http://php.net/manual/ru/curl.installation.php">Инструкция</a></td>
            </tr>
            <?php
        } else {
            ?>
            <tr class="success">
                <td>curl</td>
                <td>установлено</td>
                <td></td>
            </tr>
            <?php
        }
        ?>

        <?php
        if (!$this->isphpgd) {
            ?>
            <tr class="danger">
                <td>php-gd</td>
                <td>не установлено</td>
                <td><a target="_blank" href="http://php.net/manual/ru/image.installation.php">Инструкция</a></td>
            </tr>
            <?php
        } else {
            ?>
            <tr class="success">
                <td>php-gd</td>
                <td>установлено</td>
                <td></td>
            </tr>
            <?php
        }
        ?>


        <?php
        if (!$this->isimagick) {
            ?>
            <tr class="danger">
                <td>imagick</td>
                <td>не установлено</td>
                <td><a target="_blank" href="http://php.net/manual/ru/imagick.installation.php">Инструкция</a></td>
            </tr>
            <?php
        } else {
            ?>
            <tr class="success">
                <td>imagick</td>
                <td>установлено</td>
                <td></td>
            </tr>
            <?php
        }
        ?>   

        <?php
        if (!$this->ispdomysql) {
            ?>
            <tr class="danger">
                <td>pdo_mysql</td>
                <td>не установлено</td>
                <td><a target="_blank" href="http://php.net/manual/ru/ref.pdo-mysql.php">Инструкция</a></td>
            </tr>
            <?php
        } else {
            ?>
            <tr class="success">
                <td>pdo_mysql</td>
                <td>установлено</td>
                <td></td>
            </tr>
            <?php
        }
        ?> 


    </table>
    <?php
    if ($this->isnext) {
        ?>
        <p><a href="/install/step2" class="btn btn-success">Продолжить</a></p>
        <?php
    }
    ?>
</div>