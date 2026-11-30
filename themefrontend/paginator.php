<nav aria-label="Page navigation example">
    <ul class="pagination">
        <?php
        if (is_array($this->prev)) {
            ?>
            <li class="page-item"><a class="page-link" href="<?= $this->prev['offset']; ?>">Previous</a></li>
            <?php
        }
        ?>

        <?php
        if (count($this->prev_pages)) {
            foreach ($this->prev_pages as $arr) {
                ?>
                <li class="page-item"><a class="page-link" href="<?= $arr['offset']; ?>"><?= $arr['page']; ?></a></li>

                <?php
            }
        }
        ?>
        <li class="page-item active"><a class="page-link" href="#"><?= $this->current_page ?></a></li>

        <?php
        if (count($this->next_pages)) {
            foreach ($this->next_pages as $arr) {
                ?>

                <li class="page-item"><a class="page-link" href="<?= $arr['offset']; ?>"><?= $arr['page']; ?></a></li>

                <?php
            }
        }
        ?>
        <?php
        if (is_array($this->next)) {
            ?>

            <li class="page-item"><a class="page-link" href="<?= $this->next['offset']; ?>">Next</a></li>
                <?php
            }
            ?>


    </ul>
</div><!-- //.pagination -->