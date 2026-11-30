<div class="pagination">
    <ul class="list-unstyled list-inline">
        <?php
        if (is_array($this->prev)) {
            ?>

            <li><a href="<?= $this->prev['offset']; ?>"><i class="fa fa-angle-left" aria-hidden="true"></i></a></li>
            <?php
        }
        ?>

        <?php
        if (count($this->prev_pages)) {
            foreach ($this->prev_pages as $arr) {
                ?>

                <li><a href="<?= $arr['offset']; ?>"><?= $arr['page']; ?></a></li>
                <?php
            }
        }
        ?>

        <li class="active"><a href="#"><?= $this->current_page ?></a></li>
        <?php
        if (count($this->next_pages)) {
            foreach ($this->next_pages as $arr) {
                ?>

                <li><a href="<?= $arr['offset']; ?>"><?= $arr['page']; ?></a></li>
                <?php
            }
        }
        ?>
        <?php
        if (is_array($this->next)) {
            ?>

            <li><a href="<?= $this->next['offset']; ?>"><i class="fa fa-angle-right" aria-hidden="true"></i></a></li>
                    <?php
                }
                ?>


    </ul>
</div><!-- //.pagination -->