<!DOCTYPE html>
<html>
    <head lang="en">
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
        <title><?php echo plugsystem\GlobalParams::getTitle(); ?></title>
        <!-- Import main styles -->
        <link rel="stylesheet" href="{asset}template/assets/libs/font-awesome/css/font-awesome.css">
        <link rel="stylesheet" href="{asset}template/assets/css/bootstrap.css">
        <link rel="stylesheet" href="{asset}template/assets/css/animate.css">
        <link rel="stylesheet" href="{asset}template/assets/libs/owlcarousel/assets/owl.carousel.css">
        <link rel="stylesheet" href="{asset}template/assets/libs/owlcarousel/assets/owl.theme.default.css">
        <link rel="stylesheet" href="{asset}template/assets/css/style.css">
        <script src="{asset}template/assets/js/wow.min.js"></script>
        <script>new WOW().init();</script>
        <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
      <![endif]-->
    </head>
    <body>

        <header class="header">
            <nav class="navbar navbar-default">
                <div class="top-menu">
                    <div class="container">
                        <div class="row">
                            <div class="navbar-header col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                <a class="navbar-brand" href="index1.html">
                                    <img src="{asset}template/assets/img/logo.png" alt="">
                                </a>
                                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-main">
                                    <span class="icon-bar"></span>
                                    <span class="icon-bar"></span>
                                    <span class="icon-bar"></span>
                                </button>
                                <button type="button" class="user-toggle collapsed" data-toggle="collapse" data-target="#user-form" aria-expanded="false" aria-controls="user-form"><i class="fa fa-user-o" aria-hidden="true"></i></button>
                            </div><!-- //.col-* -->
                            <div class="navbar-icons col-lg-3 col-md-2 col-sm-6 hidden-xs">
                                <ul class="list-unstyled list-inline">
                                    <li><a href="#"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                                    <li><a href="#"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
                                    <li><a href="#"><i class="fa fa-google-plus" aria-hidden="true"></i></a></li>
                                    <li><a href="#"><i class="fa fa-vimeo" aria-hidden="true"></i></a></li>
                                    <li><a href="#"><i class="fa fa-youtube-play" aria-hidden="true"></i></a></li>
                                    <li><a href="#"><i class="fa fa-yelp" aria-hidden="true"></i></a></li>
                                </ul>
                            </div><!-- //.col-* -->
                            <div class="navbar-login col-lg-6 col-md-7 col-sm-12 col-xs-12">
                                <form action="#" class="form-inline for-desctope" style="display:none;">
                                    <div class="form-group">
                                        <label for="inputLogin">Телефон или E-mail</label>
                                        <input type="text" class="form-control" required>
                                    </div><!-- //.form-group -->
                                    <div class="form-group">
                                        <label for="inputPass">Пароль</label>
                                        <input type="password" class="form-control" required>
                                        <a href="#">Напомнить пароль</a>
                                    </div><!-- //.form-group -->
                                    <div class="form-group">
                                        <button type="submit">ВОЙТИ<i class="fa fa-arrow-circle-o-right" aria-hidden="true"></i></button>
                                    </div><!-- //.form-group -->
                                </form>
                                <form class="search-form for-mobile" role="search">
                                    <div class="form-group">
                                        <input type="search" class="form-control" placeholder="Поиск..." required>
                                    </div><!-- //.form-group -->
                                    <button type="submit"><i class="fa fa-search" aria-hidden="true"></i></button>
                                    <a href="#"><i class="fa fa-question" aria-hidden="true"></i></a>
                                </form><!-- //.for-mobile -->
                                <div class="for-mobile user-form collapse" style="display:none;" id="user-form">
                                    <form action="#" class="form-inline">
                                        <div class="form-group">
                                            <label for="inputLogin">Телефон или E-mail</label>
                                            <input type="text" class="form-control" required>
                                        </div><!-- //.form-group -->
                                        <div class="form-group">
                                            <label for="inputPass">Пароль</label>
                                            <input type="password" class="form-control" required>
                                            <a href="#">Напомнить пароль</a>
                                        </div><!-- //.form-group -->
                                        <div>
                                            <button type="submit">ВОЙТИ<i class="fa fa-arrow-circle-o-right" aria-hidden="true"></i></button>
                                            <a href="#" class="new-user">РЕГИСТРАЦИЯ</a>
                                        </div>
                                    </form>
                                </div><!-- //.for-mobile.user-form -->
                            </div><!-- //.col-* -->
                        </div><!-- //.row -->
                    </div><!-- //.container -->
                </div><!-- //.top-menu -->
                <div class="main-menu" id="menu">
                    <div class="container">
                        <div class="collapse navbar-collapse" id="navbar-main">
                            [menu1]

                            <ul class="nav navbar-nav navbar-right for-desctope">
                                <li class="nav-faq"><a href="#"><i class="fa fa-question" aria-hidden="true"></i></a></li>
                                <li class="nav-search">
                                    <button type="button" id="btnSearch"><i class="fa fa-search" aria-hidden="true"></i></button>
                                    <form class="search navbar-form" role="search">
                                        <div class="form-group">
                                            <input type="search" class="form-control" placeholder="Что ищем?" required>
                                        </div><!-- //.form-group -->
                                        <button type="submit"><i class="fa fa-search" aria-hidden="true"></i></button>
                                    </form>  
                                </li>
                                <li class="nav-signup" style="display:none;"><a href="#">РЕГИСТРАЦИЯ</a></li>
                            </ul>
                        </div>
                    </div><!-- //.container -->
                </div><!-- //.main-menu -->
            </nav><!-- //.navbar -->
        </header><!-- //.header -->

        <div class="main">
            <?php
            echo $this->plugin;
            ?>


        </div><!-- //.main -->


        <footer class="footer">
            <div class="footer-main">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 footer-col">
                            [block27]
                        </div><!-- //.col-* -->
                        <div class="col-lg-4 col-md-3 col-sm-6 col-xs-12 footer-col p-l-60">
                            [block28]
                        </div><!-- //.col-* -->
                        [block30]
                        <!-- //.col-* -->
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12 footer-col p-l-60">
                            <h4>Меню</h4>
                            [menu2]
                            <div id="top">
                                <i class="fa fa-chevron-up" aria-hidden="true"></i>
                            </div><!-- //#top -->
                        </div><!-- //.col-* -->
                    </div><!-- //.row -->
                </div><!-- //.container -->
            </div><!-- //.footer-main -->
            <div class="footer-bottom">
                <div class="container">
                    [block29]
                </div><!-- //.container -->
            </div><!-- //.footer-bottom -->
        </footer><!-- //.footer -->
        <?php
        echo $this->footer;
        ?>
        <!--Import jQuery-->
        <script src="{asset}template/assets/js/jquery-1.11.3.min.js"></script>
        <script src="{asset}template/assets/js/jquery-migrate-1.2.1.min.js"></script>

        <!-- Owlcarousel -->
        <script src="{asset}template/assets/libs/owlcarousel/owl.carousel.js"></script>

        <!-- Bootstrap Sript -->
        <script src="{asset}template/assets/js/bootstrap.js"></script>

        <!-- Site Sripts -->
        <script src="{asset}template/assets/js/functions.js"></script>

        <!-- Mask -->
        <script src="{asset}template/assets/libs/maskedinput/jquery.maskedinput.js"></script>

        <!-- Isotop -->
        <script src="{asset}template/assets/libs/isotop/isotope.pkgd.min.js"></script>

        <!-- Spincrement -->
        <script src="{asset}template/assets/js/jquery.spincrement.js"></script>
        <script src="{asset}js/global.js"></script>


    </body>
</html>