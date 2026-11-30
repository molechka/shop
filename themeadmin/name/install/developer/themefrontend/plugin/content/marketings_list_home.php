<div class="section marketing-wrap">
    <div class="container">
        <div class="title fadeInRight wow">
            <h2>маркетинг</h2>
            <blockquote>Вообще не знаю что это такое, намечаю по умолчанию</blockquote>
        </div><!-- //.title -->
        <div class="row fadeInUp wow">
            [block8]
            <div class="col-lg-5 col-md-5 col-sm-12 col-xs-12 accordion-wrap">
                <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                    <?php
                    if (count($this->rows)) {
                        foreach ($this->rows as $key => $row) {
                            ?>
                            <div class="panel panel-default">
                                <div class="panel-heading" role="tab" id="heading<?php echo $row['last_id']; ?>">
                                    <h4 class="panel-title">
                                        <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse<?php echo $row['last_id']; ?>" aria-expanded="true" aria-controls="collapse<?php echo $row['last_id']; ?>" class="<?php
                                        if ($key > 0) {
                                            echo 'collapsed';
                                        }
                                        ?>">
                                               <?php echo $row['title_val']; ?>
                                            <span class="caret-control"></span>
                                        </a>
                                    </h4>
                                </div><!-- //.panel-heading -->
                                <div id="collapse<?php echo $row['last_id']; ?>" class=" <?php
                                if ($key > 0) {
                                    echo 'in';
                                }
                                ?> ?>panel-collapse collapse" role="tabpanel" aria-labelledby="heading<?php echo $row['last_id']; ?>">
                                    <div class="panel-body">
        <?php echo $row['anonce_val']; ?>
                                    </div>
                                </div><!-- //.panel-collapse -->
                            </div><!-- //.panel -->
                            <?php
                        }
                    }
                    ?>



                </div><!-- //.panel-group -->
            </div><!-- //.col-* -->
        </div><!-- //.row -->
        <a href="/content/marketings/index" class="btn-more" target="_blank">ПОДРОБНЕЕ</a><!-- //.row -->
    </div><!-- //.container -->
</div><!-- //.section marketing-wrap -->


