<div class="page-title contacts-title">
    <div class="container">
        <div class="text">
            <h1><?php echo $this->document['title_val']; ?></h1>
            <ul class="list-unstyled list-inline">
                <li><a href="/">Главная</a></li>
                <li>/</li>
                <li class="current"><?php echo $this->document['title_val']; ?></li>
            </ul>
        </div><!-- //.text -->
    </div><!-- //.container -->
</div><!-- //.page-title -->

<div class="contact-page">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12">
                <h2>контактная форма</h2>
                {action}

            </div><!-- //.col-* -->
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                <h2>как нас найти</h2>
                <div class="contact-info">
                    <ul class="list-unstyled list-info">
                        <li>
                            <p><?php echo $this->document['adress']; ?></p>
                        </li>
                        <li>
                            <a href="mailto: <?php echo $this->document['email1']; ?>"><?php echo $this->document['email1']; ?></a>
                            <a href="mailto: <?php echo $this->document['email2']; ?>"><?php echo $this->document['email2']; ?></a>
                        </li>
                        <li>
                            <a href="tel: <?php echo $this->document['phone2']; ?>"><?php echo $this->document['phone1']; ?></a>
                            <a href="tel: <?php echo $this->document['phone2']; ?>"><?php echo $this->document['phone2']; ?></a>
                        </li>
                        <li>
                            <ul class="list-unstyled list-inline contact-socials">
                                <li><a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $this->url; ?>" target="_blank"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                                <li><a href="https://twitter.com/home?status=<?php echo $this->url; ?>" target="_blank"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
                                <li><a href="#https://plus.google.com/share?url=<?php echo $this->url; ?>" target="_blank"><i class="fa fa-google-plus" aria-hidden="true"></i></a></li>
                                <li><a href="https://pinterest.com/pin/create/button/?url=test&media=&description=<?php echo $this->url; ?>" target="_blank"><i class="fa fa-pinterest" aria-hidden="true"></i></a></li>
                                <li><a href="https://vk.com/share.php?url=<?php echo $this->url; ?>" target="_blank"><i class="fa fa-vk" aria-hidden="true"></i></a></li>
                                <li><a href="http://www.ok.ru/dk?st.cmd=addShare&st.s=1&st._surl=<?php echo $this->url; ?>&st.comments=" target="_blank"><i class="fa fa-odnoklassniki" aria-hidden="true"></i></a></li>
                            </ul>
                        </li>
                    </ul><!-- //.info-block -->
                </div><!-- //. -->
            </div><!-- //.col-* -->
        </div><!-- //.row -->
        <div class="row">
            <div class="map-wrap">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2245.313471002161!2d37.61807132472146!3d55.75305658815526!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x46b54a5759f5b76b%3A0xde502cd817a1b053!2z0JzQsNCy0LfQvtC70LXQuSDQki4g0JguINCb0LXQvdC40L3QsA!5e0!3m2!1sru!2sua!4v1510251861579" width="100%" height="430" frameborder="0" style="border:0" allowfullscreen></iframe>
            </div><!-- //.map-wrap -->
        </div><!-- //.row -->
    </div><!-- //.container -->
</div><!-- //.contact-page -->
