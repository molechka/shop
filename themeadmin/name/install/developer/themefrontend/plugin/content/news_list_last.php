<h3><?php echo $this->block['title']; ?></h3>
<ul class="list-unstyled exclusive">
    <?php
    if (count($this->rows)) {
        foreach ($this->rows as $row) {
            ?>
            <li><a href="/content/news/<?php echo $row['last_id']; ?>">
                    <img src="<?php echo $row['image_val']; ?>" alt="">
                    <h3><?php echo $row['title_val']; ?></h3>
                    <span><?php echo date('d/m/Y', strtotime($row['date'])); ?></span>
                </a></li>
            <?php
        }
    }
    ?>


</ul>
