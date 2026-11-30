<div class="page-title marketing-title">
    <div class="container">
        <div class="text">
            <h1>маркетинг</h1>
            <ul class="list-unstyled list-inline">
                <li><a href="/">Главная</a></li>
                <li>/</li>
                <li class="current">Маркетинг</li>
            </ul>
        </div><!-- //.text -->
    </div><!-- //.container -->
</div><!-- //.page-title -->


<div class="container">
    <div class="sidebar zoomIn wow">
        <div class="left-menu">
            <ul class="list-unstyled" id="leftMenu">
                <li>Услуги для вашего бизнеса</li>
                <?php
                if (count($this->rows)) {
                    foreach ($this->rows as $key => $row) {
                        ?>
                        <li class="<?php
                        if ($key == 0) {
                            echo 'active';
                        }
                        ?>"><a href="#pageContent<?php echo $row['last_id']; ?>"><?php echo $row['title']; ?>
                                    <?php
                                    if ((int) $row['isnew'] == 1) {
                                        ?>
                                    <span class="text-red">New</span>
                                    <?php
                                }
                                ?>
                            </a></li>
                        <?php
                    }
                }
                ?>

            </ul>
        </div><!-- //.left-menu -->
    </div><!-- //.sidebar -->
</div><!-- //.container -->

<div class="tab-content">
    <?php
    if (count($this->rows)) {
        foreach ($this->rows as $key => $row) {
            ?>
            <div class="page-content tab-pane fade in  <?php
            if ($key == 0) {
                echo 'active';
            }
            ?>" id="pageContent<?php echo $row['last_id']; ?>">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-9 col-md-9 col-sm-12 col-xs-12 col-lg-offset-3 col-md-offset-3">
                            <div class="article">
                                <div class="title zoomIn wow">
                                    <h2><?php echo $row['title_val']; ?></h2>
                                    <blockquote><?php echo $row['quote_val']; ?></blockquote>
                                </div><!-- //.tile -->
                                <div class="text zoomIn wow">
                                    <?php echo $row['content_val']; ?>

                                </div><!-- //.text -->
                            </div><!-- //.article -->
                        </div><!-- //.col-* -->
                    </div><!-- //.row -->
                </div><!-- //.container -->

                <?php
                echo $row['features_val'];
                ?>

                [block9]

                <div class="cases zoomIn wow">
                    <div class="container">

                        [block{"id": 10,"fields":{"category":{"type":"=","value":"<?php echo $row['last_id']; ?>"}}}] 

                    </div><!-- //.container -->
                </div><!-- //.cases -->

            </div>
            <?php
        }
    }
    ?>

</div>
