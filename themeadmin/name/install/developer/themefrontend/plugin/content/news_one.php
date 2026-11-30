<div class="page-title blog-title">
    <div class="container">
        <div class="text">
            <h1><?php echo $this->document['title']; ?></h1>
            <ul class="list-unstyled list-inline">
                <li><a href="/">Home</a></li>
                <li>/</li>
                <li><a href="/content/news/index">Блог</a></li>
                <li>/</li>
                <li class="current"><?php echo $this->document['title']; ?></li>
            </ul>
        </div><!-- //.text -->
    </div><!-- //.container -->
</div><!-- //.page-title -->

<div class="blog-page">
    <div class="container">
        <div class="row">
            <div class="col-lg-9 col-md-9 col-sm-12 col-xs-12">
                <div class="article-single">
                    <img src="<?php echo $this->document['image_val']; ?>" alt="" class="img-responsive">
                    <h2><a href="#"><?php echo $this->document['title_val']; ?></a></h2>
                    <div class="article-info">
                        <a href="#"><i class="fa fa-user" aria-hidden="true"></i><?php echo $this->document['author_val']; ?></a>
                        <a href="#"><i class="fa fa-calendar-check-o" aria-hidden="true"></i><?php echo date('d/m/Y', strtotime($this->document['date_val'])); ?></a>
                        <a href="#"><i class="fa fa-comments" aria-hidden="true"></i>03 Комментария</a>
                    </div><!-- //.news-info -->
                    <?php
                    echo $this->document['content_val'];
                    ?>
                    <div class="article-footer">
                        <div>
                            <span>Поделиться в:</span>
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $this->url; ?>" target="_blank"><i class="fa fa-facebook" aria-hidden="true"></i></a>
                            <a href="https://twitter.com/home?status=<?php echo $this->url; ?>" target="_blank"><i class="fa fa-twitter" aria-hidden="true"></i></a>
                            <a href="https://plus.google.com/share?url=<?php echo $this->url; ?>" target="_blank"><i class="fa fa-google-plus" aria-hidden="true"></i></a>
                            <a href="https://pinterest.com/pin/create/button/?url=test&media=&description=<?php echo $this->url; ?>" target="_blank"><i class="fa fa-pinterest" aria-hidden="true"></i></a>
                            <a href="https://vk.com/share.php?url=<?php echo $this->url; ?>" target="_blank"><i class="fa fa-vk" aria-hidden="true"></i></a>
                        </div>
                        <div>
                            <span>Теги:</span>
                            <?php
                            $arrays = mb_split(",", $this->document['tags']);
                            if (count($arrays)) {
                                foreach ($arrays as $arr) {
                                    ?>
                                    <a href="#"><?php echo $arr; ?></a>
                                    <?php
                                }
                            }
                            ?>
                            ,

                        </div>
                    </div><!-- //.article-footer -->
                </div><!-- //.article-single -->

                [block{"id":21 ,"fields":{"last_id":{"type":"!=","value":"<?php echo $this->document['last_id']; ?>"},"category":{"type":"=","value":"<?php echo $this->document['category']; ?>"}}}] 

                <div class="comments" style="display:none;">
                    <h2>03 Комментария</h2>
                    <ul class="media-list">
                        <!-- Комментарий (уровень 1) -->
                        <li class="media">
                            <div class="media-left">
                                <a href="#"><img src="{asset}template/assets/img/blog/avatar1.jpg" alt="" class="media-object"></a>
                            </div><!-- //.media-left -->
                            <div class="media-body">
                                <div class="media-heading">
                                    <div class="author">
                                        <a href="#">Kolyan”ch</a>
                                    </div><!-- //.author -->
                                    <a href="#" class="replay">Ответить</a>
                                    <div class="metadata">
                                        <span class="date">08 Дек, 2016</span><span class="online">&nbsp;&nbsp;&nbsp;/&nbsp;&nbsp;&nbsp;Был в сети 2 часа назад</span>
                                    </div><!-- //.metadata -->
                                </div><!-- //.media-heading -->
                                <div class="media-text">
                                    Отличный бренд!!! Так как я на лицо не очень, часто покупаю его жене)) С каждым разом когда она принимает средства от этого бренда, я становлюсь красивее!!! Пэтому рекомендую всем данный бренд. Только с ним и всегда по жизни. Сорян за ошибки, ибо неграммотный.
                                </div><!-- //.media-text -->

                                <!-- Комментарий (уровень 2) -->
                                <div class="media">
                                    <div class="media-left">
                                        <a href="#"><img src="{asset}template/assets/img/blog/avatar2.jpg" alt="" class="media-object"></a>
                                    </div><!-- //.media-left -->
                                    <div class="media-body">
                                        <div class="media-heading">
                                            <div class="author">
                                                <a href="#">Maria Tumbochkina</a>
                                            </div><!-- //.author -->
                                            <a href="#" class="replay">Ответить</a>
                                            <div class="metadata">
                                                <span class="date">08 Дек, 2016</span><span class="online">&nbsp;&nbsp;&nbsp;/&nbsp;&nbsp;&nbsp;В сети</span>
                                            </div><!-- //.metadata -->
                                        </div><!-- //.media-heading -->
                                        <div class="media-text">Не гоните уважаемый!!! Только водка,  только ХАРДКОР!!!!! Я своему беру Бренд “VODKA” уже 10 лет, он преобразился до не узнаваемости.</div><!-- //.media-text -->
                                    </div><!-- //.media-body -->
                                </div><!-- //.media -->
                                <!-- Конец вложенного комментария (уровень 2) -->

                            </div><!-- //.media-body -->
                        </li><!-- //.media -->
                        <!-- Конец комментария (уровень 1) -->

                        <!-- Комментарий (уровень 1) -->
                        <li class="media">
                            <div class="media-left">
                                <a href="#"><img src="{asset}template/assets/img/blog/avatar3.jpg" alt="" class="media-object"></a>
                            </div><!-- //.media-left -->
                            <div class="media-body">
                                <div class="media-heading">
                                    <div class="author">
                                        <a href="#">Boyarishnik</a>
                                    </div><!-- //.author -->
                                    <a href="#" class="replay">Ответить</a>
                                    <div class="metadata">
                                        <span class="date">08 Дек, 2016</span><span class="online">&nbsp;&nbsp;&nbsp;/&nbsp;&nbsp;&nbsp;Был в сети 19 минут назад</span>
                                    </div><!-- //.metadata -->
                                </div><!-- //.media-heading -->
                                <div class="media-text">Бренд неплохой, частенько употребляю и пользуюсь как косметическим средством. Но зараза он шибко дорогой выходит. Поэтому повседневным средством для меня больше подходит Боярышник, дешево и сердито!</div><!-- //.media-text -->
                            </div><!-- //.media-body -->
                        </li><!-- //.media -->
                        <!-- Конец комментария (уровень 1) -->
                    </ul>
                </div><!-- //.comments -->

                <div class="reply-form">
                    <h2>ваш комментарий</h2>
                    <form action="#">
                        <div class="row">
                            <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <input type="text" class="form-control" placeholder="Имя Фамилия" required>
                            </div><!-- //.form-group -->
                            <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <input type="email" class="form-control" placeholder="Email Адрес" required>
                            </div><!-- //.form-group -->
                        </div><!-- //.row -->
                        <div class="row">
                            <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <textarea class="form-control" placeholder="Введите сюда пожалуйства ваш комментарий"></textarea>
                            </div><!-- //.form-group -->
                        </div><!-- //.row -->
                        <button type="submit">отправить</button>
                    </form>
                </div><!-- //.reply-form -->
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