<div class="otzyvy fadeInDown wow">
    <div id="otzyvyCarousel" class="carousel fade">
        <div class="container">
            <div class="carousel-inner">
                <?php
                if (count($this->rows)) {
                    foreach ($this->rows as $key => $row) {
                        ?>
                        <div class="item <?php
                        if ($key == 0) {
                            echo 'active';
                        }
                        ?>">
                            <h3><?php echo $row['review_val']; ?></h3>
                            <div class="user-description">
                                <img src="<?php echo $row['image_val']; ?>" alt="">
                                <span class="date"><i class="fa fa-calendar-check-o" aria-hidden="true"></i><?php echo date('d/m/Y', strtotime($row['date_val'])); ?></span>
                                <a href="#" class="user-name"><?php echo $row['name_val']; ?></a>
                                <span><?php echo $row['job_val']; ?></span>
                                <a style="display:none;" href="#" class="btn" target="_blank">Страница Beauty Liberty</a>
                            </div><!-- //.user-description -->
                        </div><!-- //.item -->
                        <?php
                    }
                }
                ?>



            </div><!-- //.carousel-inner -->

            <a class="carousel-control left" href="#otzyvyCarousel" data-slide="prev">‹</a>
            <a class="carousel-control right" href="#otzyvyCarousel" data-slide="next">›</a>

        </div><!-- //.container -->

    </div><!-- //#otzyvyCarousel -->
</div><!-- //.otzyvy -->