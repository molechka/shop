<div class="section blog-wrap">
    <div class="container">
        <div class="title fadeInRight wow">
            <h2>БЛОГ КОМПАНИИ</h2>
            <blockquote>Тут самые отличные новости и бла бла бла</blockquote>
        </div><!-- //.title -->
        <div class="row">
            <?php
            if (count($this->rows)) {
                foreach ($this->rows as $row) {
                    ?>
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                        <div class="blog-item fadeInUp wow">
                            <div class="blog-img">
                                <img src="<?php echo $row['image_val']; ?>" alt="">
                                <span><?php echo date('d/m/Y', strtotime($row['date'])); ?></span>
                            </div><!-- //.blog-img -->
                            <div class="blog-info">
                                <h3><a href="/content/news/<?php echo $row['last_id']; ?>"><?php echo $row['title']; ?></a></h3>
                                <a href="#"><i class="fa fa-user" aria-hidden="true"></i><?php echo $row['author']; ?></a>
                                <div class="blog-tags">
                                    <i class="fa fa-tag" aria-hidden="true"></i>
                                    <?php
                                    $tags = mb_split(",", $row['tags']);
                                    if (count($tags)) {
                                        foreach ($tags as $tag) {
                                            ?>
                                            <a href="#"><?php echo $tag; ?></a>
                                            <?php
                                        }
                                    }
                                    ?>
                                    , 

                                </div><!-- //.blog-tags -->
                                <?php
                                echo $row['anonce'];
                                ?>
                            </div><!-- //.blog-info -->
                        </div><!-- //.blog-item -->
                    </div><!-- //.col-* -->
                    <?php
                }
            }
            ?>

        </div><!-- //.row -->
        <a href="/content/news/index" class="btn-more fadeInRight wow" target="_blank" data-wow-delay="2s">ПОДРОБНЕЕ</a>
    </div><!-- //.container -->
</div><!-- //.blog-block -->