<!DOCTYPE html>

<!--[if IE 9]>         <html class="no-js lt-ie10" lang="en"> <![endif]-->
<!--[if gt IE 9]><!--> <html class="no-js" lang="en"> <!--<![endif]-->
    <head>
        <meta charset="utf-8">

        <title>Вход в админ.панель</title>


        <meta name="robots" content="noindex, nofollow">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">

        <!-- Icons -->
        <!-- The following icons can be replaced with your own, they are used by desktop and mobile browsers -->
        <link rel="shortcut icon" href="/themeadmin/name/img/favicon.png">
        <link rel="apple-touch-icon" href="/themeadmin/name/img/icon57.png" sizes="57x57">
        <link rel="apple-touch-icon" href="/themeadmin/name/img/icon72.png" sizes="72x72">
        <link rel="apple-touch-icon" href="/themeadmin/name/img/icon76.png" sizes="76x76">
        <link rel="apple-touch-icon" href="/themeadmin/name/img/icon114.png" sizes="114x114">
        <link rel="apple-touch-icon" href="/themeadmin/name/img/icon120.png" sizes="120x120">
        <link rel="apple-touch-icon" href="/themeadmin/name/img/icon144.png" sizes="144x144">
        <link rel="apple-touch-icon" href="/themeadmin/name/img/icon152.png" sizes="152x152">
        <link rel="apple-touch-icon" href="/themeadmin/name/img/icon180.png" sizes="180x180">
        <!-- END Icons -->

        <!-- Stylesheets -->
        <!-- Bootstrap is included in its original form, unaltered -->
        <link rel="stylesheet" href="/themeadmin/name/css/bootstrap.min.css">

        <!-- Related styles of various icon packs and plugins -->
        <link rel="stylesheet" href="/themeadmin/name/css/plugins.css">

        <!-- The main stylesheet of this template. All Bootstrap overwrites are defined in here -->
        <link rel="stylesheet" href="/themeadmin/name/css/main.css">

        <!-- Include a specific file here from css/themes/ folder to alter the default theme of the template -->

        <!-- The themes stylesheet of this template (for using specific theme color in individual elements - must included last) -->
        <link rel="stylesheet" href="/themeadmin/name/css/themes.css">
        <link rel="stylesheet" href="{asset}css/themes/passion.css">
        <!-- END Stylesheets -->

        <!-- Modernizr (browser feature detection library) -->
        <script src="/themeadmin/name/js/vendor/modernizr-3.3.1.min.js"></script>
    </head>
    <body>
        <!-- Full Background -->
        <!-- For best results use an image with a resolution of 1280x1280 pixels (prefer a blurred image for smaller file size) -->
        <img src="/themeadmin/name/img/placeholders/layout/login2_full_bg.jpg" alt="Full Background" class="full-bg animation-pulseSlow">
        <!-- END Full Background -->

        <!-- Login Container -->
        <div id="login-container"> 
            <!-- Login Header -->
            <h1 class="h2 text-light text-center push-top-bottom animation-pullDown">
                <i class="fa fa-cube text-light-op"></i> <strong>noi.studio</strong>
            </h1>
            <!-- END Login Header -->

            <!-- Login Block -->
            <div class="block animation-fadeInQuick">
                <!-- Login Title -->
                <div class="block-title">
                    <h2>Представьтесь</h2>
                </div>
                <!-- END Login Title -->

                <!-- Login Form -->
                <form id="form-login" action="<?php echo \plugsystem\GlobalParams::$helper->link("doauth"); ?>" method="post" class="form-horizontal">
                    <div class="form-group">
                        <label for="login-email" class="col-xs-12">Логин</label>
                        <div class="col-xs-12">
                            <input type="text"   name="login" class="form-control" placeholder="Ваш логин..">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="login-password" class="col-xs-12">Пароль</label>
                        <div class="col-xs-12">
                            <input type="password" id="password" name="password" class="form-control" placeholder="Ваш пароль..">
                        </div>
                    </div>
                    <div class="form-group form-actions">
                        <div class="col-xs-8">
                            <?php echo \plugsystem\GlobalParams::$helper->c("csrf")->input(); ?>
                        </div>
                        <div class="col-xs-4 text-right">
                            <button type="submit" class="btn btn-effect-ripple btn-sm btn-success">Войти</button>
                        </div>
                    </div>
                </form>
                <!-- END Login Form -->

                <!-- Social Login -->


                <!-- END Social Login -->
            </div>
            <!-- END Login Block -->

            <!-- Footer -->
            <footer class="text-muted text-center animation-pullUp">
                <small><span id="year-copy"></span> &copy; <a href="http://noi.studio" target="_blank">noi.studio</a></small>
            </footer>
            <!-- END Footer -->
        </div>
        <!-- END Login Container -->

        <!-- jQuery, Bootstrap, jQuery plugins and Custom JS code -->
        <script src="/themeadmin/name/js/vendor/jquery-2.2.4.min.js"></script>
        <script src="/themeadmin/name/js/vendor/bootstrap.min.js"></script>
        <script src="/themeadmin/name/js/plugins.js"></script>
        <script src="/themeadmin/name/js/app.js"></script>

        <!-- Load and execute javascript code used only in this page -->
        <script src="/themeadmin/name/js/pages/readyLogin.js"></script>
        <script>$(function () {
                ReadyLogin.init();
            });</script>
        <link rel="stylesheet" href="/themeadmin/name/notify/themes/alertify.core.css" />
        <link rel="stylesheet" href="/themeadmin/name/notify/themes/alertify.default.css" id="toggleCSS" />
        <script src="/themeadmin/name/notify/lib/alertify.min.js"></script>
        <script>
<?php
$notifys = \plugsystem\models\NotifyModel::getAll();
if (count($notifys)) {
    foreach ($notifys as $notify) {
        ?>
                    alertify.alert("<?php echo $notify; ?>");
        <?php
    }
}
?>

        </script>

    </body>
</html>
