<div class="page-title team-title">
    <div class="container">
        <div class="text">
            <h1><?php echo $this->document['name_val']; ?></h1>
            <ul class="list-unstyled list-inline">
                <li><a href="/">Home</a></li>
                <li>/</li>
                <li><a href="/content/team/index">Команда</a></li>
                <li>/</li>
                <li class="current"><?php echo $this->document['name_val']; ?></li>
            </ul>
        </div><!-- //.text -->
    </div><!-- //.container -->
</div><!-- //.page-title -->

<div class="team-page">
    <div class="container">
        <div class="row">
            <div class="col-lg-9 col-md-9 col-sm-12 col-xs-12 team-user-page">
                <div class="clearfix">
                    <img src="<?php echo $this->document['photo_val']; ?>" alt="" class="img-responsive user-pic">
                    <div class="user-info">
                        <a style="display:none" href="#" target="_blank">Страница Beauty Liberty</a>
                        <h2><?php echo $this->document['name_val']; ?> <span><?php echo $this->document['job_val']; ?></span></h2>
                    </div><!-- //.user-info -->
                    <dl>
                        <dt>Полное имя:</dt>
                        <dd><?php echo $this->document['fullname_val']; ?></dd>
                        <dt>Эксперт в:</dt>
                        <dd><?php echo $this->document['expert_val']; ?></dd>
                        <dt>Опыт:</dt>
                        <dd><?php echo $this->document['xperience_val']; ?></dd>
                        <dt>Навыки:</dt>
                        <dd><?php echo $this->document['skills_val']; ?></dd>
                    </dl>
                    <div class="user-info">
                        <?php echo $this->document['about_val']; ?>
                    </div><!-- //.user-info -->
                </div><!-- //.row -->
                <?php
                echo $this->document['content_val'];
                ?>
                <div class="row">
                    <div class="col-lg-5 col-md-5 col-sm-12 col-xs-12">
                        <h3>Контактная информация</h3>
                        <ul class="list-unstyled list-info">
                            <li>
                                <p><?php echo $this->document['adress']; ?></p>
                            </li>
                            <li>
                                <a href="mailto: <?php echo $this->document['email1']; ?>"><?php echo $this->document['email1']; ?></a>
                                <a href="mailto: <?php echo $this->document['email2']; ?>"><?php echo $this->document['email2']; ?></a>
                            </li>
                            <li>
                                <a href="tel: +<?php echo $this->document['phone1']; ?>">+ <?php echo $this->document['phone1']; ?></a>
                                <a href="tel: +<?php echo $this->document['phone2']; ?>">+ <?php echo $this->document['phone2']; ?></a>
                            </li>
                            <li>
                                <ul class="list-unstyled list-inline contact-socials">
                                    <li><a href="#" target="_blank"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                                    <li><a href="#" target="_blank"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
                                    <li><a href="#" target="_blank"><i class="fa fa-google-plus" aria-hidden="true"></i></a></li>
                                    <li><a href="#" target="_blank"><i class="fa fa-vimeo" aria-hidden="true"></i></a></li>
                                </ul>
                            </li>
                        </ul><!-- //.list-info -->
                    </div><!-- //.col-* -->
                    <div class="col-lg-7 col-md-7 col-sm-12 col-xs-12">
                        <div class="page-block" style="display:none;">
                            <h4><a href="#">Cтраница сотрудника в BEAUTY LIBERTY</a></h4>
                            <a href="#"><img src="{asset}template/assets/img/team/img_placeholder.jpg" alt="" class="img-responsive"></a>
                        </div><!-- //.page-block -->
                    </div><!-- //.col-* -->
                </div><!-- //.row -->
            </div><!-- //.col-* -->
            <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                <div class="sidebar-right">
                    <h3>вакансии beauty liberty</h3>
                    <ul class="list-unstyled vacancy">
                        <li><a href="#">Администратор<span>(36)</span></a></li>
                        <li><a href="#">Бухгалтер<span>(27)</span></a></li>
                        <li><a href="#">Водитель<span>(19)</span></a></li>
                        <li><a href="#">Секретарь<span>(1)</span></a></li>
                        <li><a href="#">Виночерпий<span>(21)</span></a></li>
                    </ul>
                    <?php
                    $content = new content\controllers\frontend\Content();
                    echo $content->block("team", "_others", array(
                        "and",
                        array("team.enable" => 1),
                        array("!=", 'team.last_id', $this->document['last_id'])
                            ), 3);
                    ?>
                </div><!-- //.sidebar -->
            </div><!-- //.col-* -->
        </div><!-- //.row -->
    </div><!-- //.container -->
</div><!-- //.team-page -->
