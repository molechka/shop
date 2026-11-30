<div class="page-title blog-title">
    <div class="container">
        <div class="text">
            <h1>БЛОГ КОМПАНИИ</h1>
            <ul class="list-unstyled list-inline">
                <li><a href="/">Home</a></li>
                <li>/</li>
                <li class="current">Блог</li>
            </ul>
        </div><!-- //.text -->
    </div><!-- //.container -->
</div><!-- //.page-title -->

<div class="blog-page">
    <div class="container">
        <div class="row">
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
            <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                <div class="sidebar-right">

                    <h3>категории новостей</h3>

                    <ul class="list-unstyled news">
                        <li><a href="/content/news/list">Все<span>(<?php echo $this->count; ?>)</span></a></li>
                        <?php
                        $categorys = content\models\HelperModel::one_to_many("catnews", "news", "category");
                        if (count($categorys)) {
                            foreach ($categorys as $cat) {
                                ?>
                                <li><a href="/content/catnews/<?php echo $cat['last_id']; ?>"><?php echo $cat['title']; ?><span>(<?php echo $cat['countrows']; ?>)</span></a></li>
                                <?php
                            }
                        }
                        ?>


                    </ul>
                    [block16]
                    <!--                    <h3>архив новостей</h3>
                                        <ul class="list-unstyled archive" data-visible="5">
                                            <li><a href="#">Декабрь, 2016<span>(36)</span></a></li>
                                            <li><a href="#">Ноябрь, 2016<span>(27)</span></a></li>
                                            <li><a href="#">Октябрь, 2016<span>(19)</span></a></li>
                                            <li><a href="#">Сентябрь, 2016<span>(26)</span></a></li>
                                            <li><a href="#">Август, 2016<span>(14)</span></a></li>
                                            <ul class="list-unstyled archive collapse" id="archiveMore">
                                                <li><a href="#">Декабрь, 2016<span>(36)</span></a></li>
                                                <li><a href="#">Ноябрь, 2016<span>(27)</span></a></li>
                                                <li><a href="#">Октябрь, 2016<span>(19)</span></a></li>
                                                <li><a href="#">Сентябрь, 2016<span>(26)</span></a></li>
                                                <li><a href="#">Август, 2016<span>(14)</span></a></li>
                                            </ul>
                                            <li><a role="button" data-toggle="collapse" href="#archiveMore" aria-expanded="false" aria-controls="archiveMore">...</a></li>
                                        </ul>-->
                    [block18]
                    [block19]
                    [block17]
                </div><!-- //.sidebar -->
            </div><!-- //.col-* -->
        </div><!-- //.row -->
    </div><!-- //.container -->
</div><!-- //.team-page -->