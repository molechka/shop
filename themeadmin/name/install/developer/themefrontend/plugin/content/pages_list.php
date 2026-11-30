<?php
if (count($this->rows)) {
    foreach ($this->rows as $row) {
        ?>
        <p><a href="/content/pages/<?php echo $row["last_id"]; ?>"><?php echo $row["title_val"]; ?></a>
        </p>
        <?php
    }
} echo $this->pages;
