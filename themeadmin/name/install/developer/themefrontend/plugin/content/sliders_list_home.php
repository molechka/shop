<div class="slider-wrap">
    <div id="sliderHomepage" class="carousel slide" data-ride="carousel">

        <!-- Wrapper for slides -->
        <div class="carousel-inner" role="listbox">
            <?php
            if (count($this->rows)) {
                foreach ($this->rows as $key => $row) {
                    ?>
                    <div class="item <?php
                    if ($key == 0) {
                        echo 'active';
                    }
                    ?>">
                        <img src="<?php echo $row['image_val']; ?>" alt="">
                        <div class="carousel-caption">
                            <div class="container">
                                <div class="row">
                                    <div class="col-lg-7 col-md-8 col-sm-12 col-xs-12">
                                        <div class="caption-wrap">
                                            <h1><?php echo $row['title_val']; ?> <span><?php echo $row['subtitle_val']; ?></span></h1>
        <?php echo $row['content_val']; ?>
                                            <a style="display:none;" href="<?php echo $row['link_val']; ?>" class="btn-more"><?php echo $row['namelink_val']; ?></a>
                                        </div><!-- //.caption-wrap --> 
                                    </div><!-- //.col-* -->
                                </div><!-- //.row --> 
                            </div><!-- //.container -->
                        </div><!-- //.carousel-caption -->
                    </div><!-- //.item.active -->   
                    <?php
                }
            }
            ?>


        </div><!-- //.carousel-inner --> 

        <!-- Controls -->
        <a class="left carousel-control" href="#sliderHomepage" role="button" data-slide="prev">
            <i class="fa fa-angle-left" aria-hidden="true"></i>
        </a>
        <a class="right carousel-control" href="#sliderHomepage" role="button" data-slide="next">
            <i class="fa fa-angle-right" aria-hidden="true"></i>
        </a>
    </div>
</div><!-- //.slider-wrap -->