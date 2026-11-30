<div class="contact">
    <div class="container">
        <h2 class="fadeInUp wow">ЗАКАЗАТЬ</h2>
        <div class="contact-wrap">
            <div class="row">
                <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12">
                    <div class="form-block zoomIn wow">
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                <p>введите данные в форму или воспользуйтесь мессенджерами </p>
                            </div><!-- //.col-* -->
                            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 text-center">
                                <?php echo $this->document['social']; ?>
                            </div><!-- //.col-* -->
                        </div><!-- //.row -->
                        {action}
                    </div><!-- //.form-block -->
                </div><!-- //.col-* -->
                <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                    <div class="info-block zoomIn wow">
                        <ul class="list-unstyled">
                            <li>
                                <img src="/themefrontend/template/assets/img/adress_icon.png" alt="">
                                <p><?php echo $this->document['adress']; ?></p>
                            </li>
                            <li>
                                <img src="/themefrontend/template/assets/img/email_icon.png" alt="">
                                <a href="mailto: <?php echo $this->document['email1']; ?>"><?php echo $this->document['email1']; ?></a>
                                <a href="mailto: <?php echo $this->document['email2']; ?>"><?php echo $this->document['email2']; ?></a>
                            </li>
                            <li>
                                <img src="/themefrontend/template/assets/img/tel_icon.png" alt="">
                                <a href="tel: <?php echo $this->document['phone1']; ?>"><?php echo $this->document['phone1']; ?></a>
                                <a href="tel: <?php echo $this->document['phone2']; ?>"><?php echo $this->document['phone2']; ?></a>
                            </li>
                        </ul>

                    </div><!-- //.info-block -->
                </div><!-- //.col-* -->
            </div><!-- //.row -->
        </div><!-- //.contact-wrap -->

    </div><!-- //.container -->
</div><!-- //.contact -->
