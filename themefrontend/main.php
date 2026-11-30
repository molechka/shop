<!doctype html>
<html lang="en">
    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <link rel="shortcut icon" href="/favicon-32x32.png" type="image/png">

        <!-- Bootstrap CSS -->
        <link rel="stylesheet" href="{asset}bootstrap4/dist/css/bootstrap.min.css"  >
        <link rel="stylesheet" href="{asset}css/main.css"  > 
        <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.2/css/all.css" integrity="sha384-oS3vJWv+0UjzBfQzYUhtDYW+Pj2yciDJxpsK1OYPAYjqT085Qq/1cq5FLXAZQ7Ay" crossorigin="anonymous">



        <title><?php echo \plugsystem\GlobalParams::getTitle(); ?></title>
    </head>
    <body>
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <a class="navbar-brand" href="#">Магазин</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item ">
                        <a class="nav-link" href="/">Главная </a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Категории
                        </a>
                        <?php
                        $categorys = shop\models\CategoryModel::getAll();
                        ?>
                        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                            <?php
                            if (count($categorys)) {
                                foreach ($categorys as $cat) {
                                    ?>
                                    <a class="dropdown-item" href="/shop/<?php echo $cat['last_id']; ?>"><?php echo $cat['title']; ?></a>
                                    <?php
                                }
                            }
                            ?>


                        </div>
                    </li>
                    <?php
                    if (!user\models\UserModel::isLogin()) {
                        ?>
                        <li class="nav-item ">
                            <a class="nav-link" href="/user/register/index">Регистрация </a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link" href="/user/login/index">Вход </a>
                        </li>
                        <?php
                    } else {
                        $user = user\models\UserModel::getMy();
                        ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown2" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <?php echo $user['name']; ?>
                            </a>

                            <div class="dropdown-menu" aria-labelledby="navbarDropdown2">
                                <a class="dropdown-item" href="/user/setup/index">Настройки</a>
                                <a class="dropdown-item" href="/user/lk/index">Личный кабинет</a>
                                <a class="dropdown-item" href="/user/lk/logout">Выйти</a>

                            </div>
                        </li>
                        <?php
                    }
                    ?>

                    <li class="nav-item">
                        <a class="nav-link disabled" href="#" tabindex="-1" aria-disabled="true">Disabled</a>
                    </li>
                </ul>
                <div class="float-right">
                    <a class="nav-link " href="/shop/cart/index" tabindex="-1" aria-disabled="true"><i class="fas fa-shopping-cart"></i> <?php echo \shop\models\CartModel::count(); ?></a>  
                </div>
                <?php
                $q = yii::$app->request->get("q");
                ?>

                <form class="form-inline my-2 my-lg-0" method="GET" action="/">
                    <input class="form-control mr-sm-2" value="<?php echo $q; ?>" type="search" name="q" placeholder="Введите название " aria-label="Search">
                    <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Найти</button>
                </form>
            </div>
        </nav>
        <div class="container-fluid">
            <div class="container">
                <?php
                if ($this->ishome == true) {
                    $shop = new \shop\controllers\frontend\Shop();
                    echo $shop->actionIndex();
                } else {
                    echo $this->plugin;
                }
                ?>
            </div>

        </div>
        <script src="https://code.jquery.com/jquery-3.3.1.min.js"  crossorigin="anonymous"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"  crossorigin="anonymous"></script>
        <script src="{asset}bootstrap4/dist/js/bootstrap.min.js"  crossorigin="anonymous"></script>


        <link rel="stylesheet" href="{asset}notify/themes/alertify.core.css" />
        <link rel="stylesheet" href="{asset}notify/themes/alertify.default.css" id="toggleCSS" />
        <script src="{asset}notify/lib/alertify.min.js"></script>

        <script type="text/javascript" src="{asset}js/global.js"></script>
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
<?php
$notifys = plugcomponents\Notify::getAll();
if (count($notifys)) {
    foreach ($notifys as $notify) {
        ?>
                    alertify.alert("<?php echo $notify['message']; ?>");
        <?php
    }
}
?>

        </script>
    </body>
</html>