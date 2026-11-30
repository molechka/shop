<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="">
<meta name="author" content="">
<title><?php echo plugsystem\GlobalParams::getTitle(); ?></title>
        <meta name="keywords" content="<?php echo plugsystem\GlobalParams::getKeywords(); ?>">
        <meta name="description" content="<?php echo plugsystem\GlobalParams::getDescription(); ?>">

<link href="{asset}template/css/bootstrap.css" rel="stylesheet">

<!--[if lt IE 9]><script src="../../docs-assets/js/ie8-responsive-file-warning.js"></script><![endif]-->

<!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.3.0/respond.min.js"></script>
    <![endif]-->

<link href="{asset}template/css/slider.css" rel="stylesheet">
</head>

<body>

[menu3]

[block35]



<?php
        echo $this->plugin;
        ?>






<footer>
<?php
            echo $this->footer;
            ?>
<p class="pull-right"><a href="#">Наверх</a></p>
<p>&copy; 2018 Демо-тема ContentO &middot; <a href="http://contento-cap.ru">Официальный сайт</a></p>
</footer>
</div>


<script src="https://code.jquery.com/jquery-1.10.2.min.js"></script>
<script src="{asset}template/js/bootstrap.min.js"></script>
<script src="{asset}template/js/holder.js"></script>
</body>
</html>

