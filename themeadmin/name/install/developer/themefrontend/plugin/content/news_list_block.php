<div class="col-lg-9 col-md-9 col-sm-12 col-xs-12">

    <?php
    if (count($this->rows)) {
        foreach ($this->rows as $row) {
            ?>
            <div class="article-single">
                <img src="<?php echo $row['image_val']; ?>" alt="" class="img-responsive">
                <h2><a href="/content/news/<?php echo $row['last_id']; ?>"><?php echo $row['title_val']; ?></a></h2>
                <div class="article-info">
                    <a href="#"><i class="fa fa-user" aria-hidden="true"></i><?php echo $row['author_val']; ?></a>
                    <a href="#"><i class="fa fa-calendar-check-o" aria-hidden="true"></i><?php echo date('d/m/Y', strtotime($row['date_val'])); ?></a>
                    <a href="#"><i class="fa fa-comments" aria-hidden="true"></i>03 Комментария</a>
                </div><!-- //.article-info -->
                <?php
                echo $row['anonce'];
                ?>
                <a href="/content/news/<?php echo $row['last_id']; ?>" target="_blank">подробнее</a>
            </div><!-- //.article-single -->
            <?php
        }
    }
    ?>



    <?php
    echo $this->pages;
    ?>
</div><!-- //.col-* -->