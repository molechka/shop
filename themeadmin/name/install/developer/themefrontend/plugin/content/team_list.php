<div class="page-title team-title">
    <div class="container">
        <div class="text">
            <h1>наша команда</h1>
            <ul class="list-unstyled list-inline">
                <li><a href="/">Главная</a></li>
                <li>/</li>
                <li class="current">Команда</li>
            </ul>
        </div><!-- //.text -->
    </div><!-- //.container -->
</div><!-- //.page-title -->

<div class="team-page">
    <div class="container">
        <div class="row">
            <?php
            if (count($this->rows)) {
                foreach ($this->rows as $row) {
                    ?>
                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6 team-single-wrap">
                        <div class="team-single">
                            <img src="<?php echo $row['photo']; ?>" alt="" class="img-responsive">
                            <div class="overlay">
                                <div class="box">
                                    <h4><a href="/content/team/<?php echo $row['last_id']; ?>" target="_blank"><?php echo $row['name']; ?></a></h4>
                                    <p><?php echo $row['job']; ?></p>
                                    <p>
                                        <span>Возраст:</span> <?php echo $row['age']; ?> лет<br>
                                        <span>Специалист:</span> <?php echo $row['specialist']; ?><br>
                                        <span>Опыт:</span> <?php echo $row['xperience']; ?>
                                    </p>
                                    <ul class="list-unstyled list-inline contact-socials">
                                        <li><a href="#" target="_blank"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                                        <li><a href="#" target="_blank"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
                                        <li><a href="#" target="_blank"><i class="fa fa-google-plus" aria-hidden="true"></i></a></li>
                                        <li><a href="#" target="_blank"><i class="fa fa-vimeo" aria-hidden="true"></i></a></li>
                                    </ul>
                                </div><!-- //.box -->
                            </div><!-- //.overlay -->
                        </div><!-- //.team-single -->
                    </div>
                    <?php
                }
            }
            ?>


        </div><!-- //.row -->
        <?php
        echo $this->pages;
        ?>
    </div><!-- //.container -->
</div><!-- //.team-page -->
