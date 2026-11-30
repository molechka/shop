<ul class="list-unstyled list-inline partners-filter">
    <li data-filter="*">Все</li>
    <?php
    if (count($this->rows)) {
        foreach ($this->rows as $row) {
            ?>
            <li data-filter=".cat<?php echo $row['last_id']; ?>"><?php echo $row['title']; ?></li>
            <?php
        }
    }
    ?>


</ul>