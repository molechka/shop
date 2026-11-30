<?php
if (count($this->rows)) {
    ?>
    <h3>другие сотрудники</h3>
    <div class="others">
        <ul class="list-unstyled">
            <?php
            foreach ($this->rows as $row) {
                ?>
                <li>
                    <img src="<?php echo $row['photo']; ?>" alt="">
                    <p>
                        <?php echo $row['name']; ?>
                        <span><?php echo $row['job']; ?></span>
                    </p>
                    <a href="/content/team/<?php echo $row['last_id']; ?>" target="_blank">перейти<i class="fa fa-arrow-circle-o-right" aria-hidden="true"></i></a>
                </li>
                <?php
            }
            ?>


        </ul>
        <a href="/content/team/index">Показать всех</a>
    </div><!-- //.others -->
    <?php
}
?>
