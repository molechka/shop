<div class="section">
    <div class="container">
        <div class="title fadeInRight wow">
            <h2>наш подход к развитию бизнеса</h2>
        </div><!-- //.title -->
        <div class="row">
            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                <div class="left-menu-black fadeInRight wow">
                    <ul class="list-unstyled" id="leftMenublack">
                        <?php
                        if (count($this->rows)) {
                            foreach ($this->rows as $key => $row) {
                                ?>
                                <li class="<?php
                                if ($key == 0) {
                                    echo 'active';
                                }
                                ?>"><a href="#paragraph<?php echo $row['last_id']; ?>"><i class="fa fa-desktop" aria-hidden="true"></i><?php echo $row['title']; ?><span><i class="fa fa-chevron-right" aria-hidden="true"></i></span></a></li>
                                    <?php
                                }
                            }
                            ?>


                    </ul>
                </div><!-- //.left-menu-black -->
            </div><!-- //.col-* -->
            <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 tab-content zoomIn wow">
                <?php
                if (count($this->rows)) {
                    foreach ($this->rows as $key => $row) {
                        ?>
                        <div class="paragraph tab-pane fade in <?php
                        if ($key == 0) {
                            echo 'active';
                        }
                        ?>" id="paragraph<?php echo $row['last_id']; ?>">
                            <h3><?php echo $row['title']; ?></h3>

                            <?php
                            echo $row['content'];
                            ?>
                        </div><!-- //.paragraph -->
                        <?php
                    }
                }
                ?>


            </div><!-- //.col-* -->
        </div><!-- //.row -->
    </div><!-- //.container -->
</div><!-- //.section -->