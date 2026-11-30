<?php
if (count($this->rows)) {
    ?>
    <div class="relative-news">
        <h2><?php echo $this->block['title']; ?></h2>
        <div class="owl-carousel owl-theme" id="relativeNews">
            <?php
            foreach ($this->rows as $row) {
                ?>
                <a href="/content/news/<?php echo $row['last_id']; ?>" class="relative-item">
                    <div class="relative-img">
                        <img src="<?php echo $row['image_val']; ?>" alt="">
                        <span><?php echo date('d/m/Y', strtotime($row['date'])); ?></span>
                    </div><!-- //.relative-img -->
                    <h3><?php echo $row['title_val']; ?></h3>
                </a><!-- //.relative-item -->
                <?php
            }
            ?>

        </div><!-- //.owl-carousel -->
    </div><!-- //.relative-news -->
    <?php
}
?>