<div class="row">
    <h4>Для завершения вы должны сделать следующие шаги.</h4>
    <ol>
        <?php
        if (count($this->files)) {
            foreach ($this->files as $file) {
                ?>
                <li>
                    <div class="row">
                        <p>Создать файл </p>  
                        <p><?php echo $file['file']; ?></p>
                        <div class="row">
                            <textarea rows="10" class="form-control"><?php echo htmlspecialchars($file['content']); ?></textarea>   
                        </div>
                        <?php
                        if ($file['status']) {
                            ?>
                            <p><span class="label label-success">Выполнено</span></p>
                            <?php
                        } else {
                            ?>
                            <p><span class="label label-danger">Не выполнено!</span></p>
                            <?php
                        }
                        ?>
                    </div>
                </li>
                <?php
            }
        }
        ?>

    </ol>
    <?php
    if ($this->finishstep) {
        ?>
        <p><a class="btn btn-danger" href="/install/show">Завершить установку</a></p>
        <?php
    }
    ?>

</div>