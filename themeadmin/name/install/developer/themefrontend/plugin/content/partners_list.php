<div class="section partners zoomIn wow">
    <div class="container">
        <div class="title fadeInRight wow">
            <h2>наши партнеры</h2>
        </div><!-- //.title -->
        <?php
        $content = new \content\controllers\frontend\Content;
        echo $content->block("catpartners");
        ?>


        <div class="partners-grid" data-visible="9">
            <?php
            if (count($this->rows)) {
                foreach ($this->rows as $row) {
                    ?>
                    <div class="element-item cat<?php echo $row['category']; ?>" data-category="cat<?php echo $row['category']; ?>">
                        <img src="<?php echo $row['image_val']; ?>" alt="">
                        <div class="overlay">
                            <div class="box">
                                <h3><?php echo $row['title_val']; ?></h3>
                                <a href="<?php echo $row['link_val']; ?>" target="_blank">ПЕРЕЙТИ</a>
                            </div><!-- //.box -->
                        </div><!-- //.overlay -->
                    </div><!-- //.element-item -->
                    <?php
                }
            }
            ?>

        </div><!-- //.partners-grid -->

        <div class="more-something more-partners">
            <a href="#morePartners" class="collapsed" data-toggle="collapse" aria-expanded="false" aria-controls="morePartners"><span class="text-control"></span><span class="caret-control"></span></a>
        </div><!-- //.more-partners  -->

    </div><!-- //.container -->
</div><!-- //.section -->
