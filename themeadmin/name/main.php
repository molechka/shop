<?php

use plugsystem;
use admins\models\AdminAuth;
use content\models\SqlModel;
?>
<!DOCTYPE html>

<!--[if IE 9]>         <html class="no-js lt-ie10" lang="en"> <![endif]-->
<!--[if gt IE 9]><!--> <html class="no-js" lang="en"> <!--<![endif]-->
    <head>
        <meta charset="utf-8">

        <title>Административная панель</title>


        <meta name="robots" content="noindex, nofollow">
        <?php echo \plugsystem\GlobalParams::$helper->c("csrf")->meta(); ?>

        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">

        <!-- Icons -->
        <!-- The following icons can be replaced with your own, they are used by desktop and mobile browsers -->
        <link rel="shortcut icon" href="{asset}img/favicon.png">
        <link rel="apple-touch-icon" href="{asset}img/icon57.png" sizes="57x57">
        <link rel="apple-touch-icon" href="{asset}img/icon72.png" sizes="72x72">
        <link rel="apple-touch-icon" href="{asset}img/icon76.png" sizes="76x76">
        <link rel="apple-touch-icon" href="{asset}img/icon114.png" sizes="114x114">
        <link rel="apple-touch-icon" href="{asset}img/icon120.png" sizes="120x120">
        <link rel="apple-touch-icon" href="{asset}img/icon144.png" sizes="144x144">
        <link rel="apple-touch-icon" href="{asset}img/icon152.png" sizes="152x152">
        <link rel="apple-touch-icon" href="{asset}img/icon180.png" sizes="180x180">
        <!-- END Icons -->

        <!-- Stylesheets -->
        <!-- Bootstrap is included in its original form, unaltered -->
        <link rel="stylesheet" href="{asset}css/bootstrap.min.css">

        <!-- Related styles of various icon packs and plugins -->
        <link rel="stylesheet" href="{asset}css/plugins.css">

        <!-- The main stylesheet of this template. All Bootstrap overwrites are defined in here -->
        <link rel="stylesheet" href="{asset}css/main.css">

        <!-- Include a specific file here from css/themes/ folder to alter the default theme of the template -->

        <!-- The themes stylesheet of this template (for using specific theme color in individual elements - must included last) -->
        <link rel="stylesheet" href="{asset}css/themes.css">
        <link rel="stylesheet" href="{asset}css/themes/passion.css">

        <!--        <link rel="stylesheet" href="{asset}css/themes/classy.css">-->
        <!-- END Stylesheets -->
        <link rel="stylesheet" type="text/css" media="screen" href="{asset}filemanager/css/elfinder.min.css">
        <link rel="stylesheet" type="text/css" media="screen" href="{asset}filemanager/css/theme.css">
        <link rel="stylesheet" href="{asset}js/newgui/dist/ui/trumbowyg.min.css"> 

        <!-- Mac OS X Finder style for jQuery UI smoothness theme (OPTIONAL) -->
        <!-- Modernizr (browser feature detection library) -->
        <script src="{asset}js/vendor/modernizr-3.3.1.min.js"></script>

    </head>
    <body id="pathadmin" data-path="{pathadmin}">
        <!-- Page Wrapper -->
        <!-- In the PHP version you can set the following options from inc/config file -->
        <!--
            Available classes:

            'page-loading'      enables page preloader
        -->
        <div id="page-wrapper" class="page-loading">
            <!-- Preloader -->
            <!-- Preloader functionality (initialized in js/app.js) - pageLoading() -->
            <!-- Used only if page preloader enabled from inc/config (PHP version) or the class 'page-loading' is added in #page-wrapper element (HTML version) -->
            <div class="preloader">
                <div class="inner">
                    <!-- Animation spinner for all modern browsers -->
                    <div class="preloader-spinner themed-background hidden-lt-ie10"></div>

                    <!-- Text for IE9 -->
                    <h3 class="text-primary visible-lt-ie10"><strong>Loading..</strong></h3>
                </div>
            </div>
            <!-- END Preloader -->

            <!-- Page Container -->
            <!-- In the PHP version you can set the following options from inc/config file -->
            <!--
                Available #page-container classes:

                'sidebar-light'                                 for a light main sidebar (You can add it along with any other class)

                'sidebar-visible-lg-mini'                       main sidebar condensed - Mini Navigation (> 991px)
                'sidebar-visible-lg-full'                       main sidebar full - Full Navigation (> 991px)

                'sidebar-alt-visible-lg'                        alternative sidebar visible by default (> 991px) (You can add it along with any other class)

                'header-fixed-top'                              has to be added only if the class 'navbar-fixed-top' was added on header.navbar
                'header-fixed-bottom'                           has to be added only if the class 'navbar-fixed-bottom' was added on header.navbar

                'fixed-width'                                   for a fixed width layout (can only be used with a static header/main sidebar layout)

                'enable-cookies'                                enables cookies for remembering active color theme when changed from the sidebar links (You can add it along with any other class)
            -->
            <div id="page-container" class="header-fixed-top sidebar-visible-lg-full enable-cookies">
                <!-- Alternative Sidebar -->
                <div id="sidebar-alt" tabindex="-1" aria-hidden="true">
                    <!-- Toggle Alternative Sidebar Button (visible only in static layout) -->
                    <a href="javascript:void(0)" id="sidebar-alt-close" onclick="App.sidebar('toggle-sidebar-alt');"><i class="fa fa-times"></i></a>

                    <!-- Wrapper for scrolling functionality -->
                    <div id="sidebar-scroll-alt">
                        <!-- Sidebar Content -->
                        <div class="sidebar-content">
                            <!-- Sidebar Section -->
                            <div class="sidebar-section">
                                <h2 class="text-light">Header</h2>
                                <p>Section content..</p>
                            </div>
                            <!-- END Sidebar Section -->
                        </div>
                        <!-- END Sidebar Content -->
                    </div>
                    <!-- END Wrapper for scrolling functionality -->
                </div>
                <!-- END Alternative Sidebar -->

                <!-- Main Sidebar -->
                <div id="sidebar">
                    <!-- Sidebar Brand -->
                    <div id="sidebar-brand" class="themed-background">
                        <a href="http://noi.studio" target="_blank" class="sidebar-title">
                            noi.studio<span class="sidebar-nav-mini-hide"></span>
                        </a>
                    </div>
                    <!-- END Sidebar Brand -->

                    <!-- Wrapper for scrolling functionality -->
                    <div id="sidebar-scroll">
                        <!-- Sidebar Content -->
                        <div class="sidebar-content">
                            <!-- Sidebar Navigation -->
                            <ul class="sidebar-nav">
                                <?php
                                $nav = (string) plugsystem\GlobalParams::get("nav");
                                $subnav = (string) plugsystem\GlobalParams::get("subnav");
                                ?>

                                <li>
                                    <a href="{pathadmin}index"  ><i class="gi gi-compass sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide">Главная</span></a>
                                </li>



                                <li class="<?php
                                if ($nav == "forms") {
                                    echo 'active';
                                }
                                ?>">
                                    <a href="#" class="sidebar-nav-menu"><i class="fa fa-chevron-left sidebar-nav-indicator sidebar-nav-mini-hide"></i><i class="fa fa-circle-o sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide">Формы</span></a>
                                    <ul>

                                        <?php
                                        $listtables = \db\JsonQuery::all("forms");
                                        if (count($listtables)) {
                                            foreach ($listtables as $table) {
                                                if (AdminAuth::have("forms_" . $table->id) or AdminAuth::have("forms_see")) {
                                                    ?>
                                                    <li class="" >
                                                        <a class="<?php
                                                        if ($subnav == "form" . $table->id) {
                                                            echo 'active';
                                                        }
                                                        ?>" href="{pathadmin}forms/manage/<?php echo $table->id; ?>"  ><i class="fa fa-pencil sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide"><?php echo $table->title; ?></span></a>
                                                    </li>
                                                    <?php
                                                }
                                            }
                                        }
                                        if (AdminAuth::have("forms_see")) {
                                            ?>
                                            <li  >
                                                <a class="<?php
                                                if ($subnav == "allforms") {
                                                    echo 'active';
                                                }
                                                ?>" href="{pathadmin}forms/index"  ><i class="fa fa-cog sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide">Все формы</span></a>
                                            </li>
                                            <?php
                                        }
                                        ?>

                                    </ul>
                                </li>


                                <li class="<?php
                                if ($nav == "content") {
                                    echo 'active';
                                }
                                ?>">
                                    <a href="#" class="sidebar-nav-menu"><i class="fa fa-chevron-left sidebar-nav-indicator sidebar-nav-mini-hide"></i><i class="fa fa-pencil-square-o sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide">Контент</span></a>
                                    <ul>
                                        <?php
                                        $params = plugsystem\GlobalParams::params();

                                        if (!(isset($params['ismongodb']) and $params['ismongodb'] == true)) {
                                            $listtables = \db\JsonQuery::all("tables", "title", "ASC");
                                            if (count($listtables)) {
                                                foreach ($listtables as $table) {
                                                    if (AdminAuth::have("content_" . $table->name) or AdminAuth::have("allcontent")) {
                                                        ?>
                                                        <li class="" >
                                                            <a class="<?php
                                                            if ($subnav == $table->name) {
                                                                echo 'active';
                                                            }
                                                            ?>" href="{pathadmin}content/manage/index/<?php echo $table->name; ?>"  ><i class="fa fa-pencil sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide"><?php echo $table->title; ?></span></a>
                                                        </li>
                                                        <?php
                                                    }
                                                }
                                            }
                                            ?>

                                            <?php
                                            if (AdminAuth::have("allcontent")) {
                                                ?>
                                                <li  >
                                                    <a class="<?php
                                                    if ($subnav == "tables") {
                                                        echo 'active';
                                                    }
                                                    ?>" href="{pathadmin}content/tables/index"  ><i class="fa fa-cog sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide">Все таблицы</span></a>
                                                </li>
                                                <?php
                                            }
                                        }
                                        $links = \plugsystem\GlobalParams::get("load_links_content");
                                        if (isset($links) and is_array($links) and count($links)) {
                                            foreach ($links as $link) {
                                                ?>
                                                <li  >
                                                    <a class="<?php
                                                    if ($subnav == $link['subnav']) {
                                                        echo 'active';
                                                    }
                                                    ?>" href="{pathadmin}<?php echo $link['href']; ?>"  ><i class="fa <?php echo $link['icon']; ?> sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide"><?php echo $link['title']; ?></span></a>
                                                </li>
                                                <?php
                                            }
                                        }
                                        ?>

                                    </ul>
                                </li>


                                <li class="<?php
                                if ($nav == "blocks") {
                                    echo 'active';
                                }
                                ?>">
                                    <a href="#" class="sidebar-nav-menu"><i class="fa fa-chevron-left sidebar-nav-indicator sidebar-nav-mini-hide"></i><i class="fa fa-th sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide">Блоки</span></a>
                                    <ul>
                                        <?php
                                        $listtables = \db\JsonQuery::all("blocks");
                                        if (count($listtables)) {
                                            foreach ($listtables as $table) {
                                                if (AdminAuth::have("block_" . $table->id) or AdminAuth::have("block_see")) {
                                                    ?>
                                                    <li class="" >
                                                        <a class="<?php
                                                        if ($subnav == "block" . $table->id) {
                                                            echo 'active';
                                                        }
                                                        ?>" href="{pathadmin}blocks/update/<?php echo $table->id; ?>"  ><i class="fa fa-pencil sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide"><?php echo $table->title; ?></span></a>
                                                    </li>
                                                    <?php
                                                }
                                            }
                                        }
                                        if (AdminAuth::have("block_see")) {
                                            ?>


                                            <li  >
                                                <a class="<?php
                                                if ($subnav == "blocks") {
                                                    echo 'active';
                                                }
                                                ?>" href="{pathadmin}blocks/index"  ><i class="fa fa-cog sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide">Все блоки</span></a>
                                            </li>
                                            <?php
                                        }
                                        ?>

                                    </ul>
                                </li>

                                <li class="<?php
                                if ($nav == "menu") {
                                    echo 'active';
                                }
                                ?>">
                                    <a href="#" class="sidebar-nav-menu"><i class="fa fa-chevron-left sidebar-nav-indicator sidebar-nav-mini-hide"></i><i class="fa fa-th sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide">Меню</span></a>
                                    <ul>
                                        <?php
                                        $listtables = \db\JsonQuery::all("menus");
                                        if (count($listtables)) {
                                            foreach ($listtables as $table) {
                                                if (AdminAuth::have("menu_" . $table->id) or AdminAuth::have("menu_see")) {
                                                    ?>
                                                    <li class="" >
                                                        <a class="<?php
                                                        if ($subnav == "menu" . $table->id) {
                                                            echo 'active';
                                                        }
                                                        ?>" href="{pathadmin}menu/update/<?php echo $table->id; ?>"  ><i class="fa fa-pencil sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide"><?php echo $table->title; ?></span></a>
                                                    </li>
                                                    <?php
                                                }
                                            }
                                        }
                                        if (AdminAuth::have("menu_see")) {
                                            ?>


                                            <li  >
                                                <a class="<?php
                                                if ($subnav == "menu") {
                                                    echo 'active';
                                                }
                                                ?>" href="{pathadmin}menu/index"  ><i class="fa fa-cog sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide">Все меню</span></a>
                                            </li>
                                            <?php
                                        }
                                        ?>

                                    </ul>
                                </li> 
                                <?php
                                $links_global = \plugsystem\GlobalParams::get("load_links_global");


                                if (is_array($links_global) and count($links_global)) {
                                    foreach ($links_global as $link) {

                                        $haveaccess = false;
                                        if (!(isset($link['onlyroot']) and is_bool($link['onlyroot']))) {
                                            $link['onlyroot'] = false;
                                        }
                                        if ($link['onlyroot'] == true and AdminAuth::isRoot()) {
                                            $haveaccess = true;
                                        } else {
                                            if (AdminAuth::have($link['name_rule'])) {
                                                $haveaccess = true;
                                            } else if (AdminAuth::isRoot()) {
                                                $haveaccess = true;
                                            }
                                        }


                                        if (!(isset($link['sub']) and is_array($link['sub']))) {
                                            $link['sub'] = array();
                                        }
                                        if ($haveaccess) {
                                            if (count($link['sub']) == 0) {
                                                ?>
                                                <li class="<?php
                                                if (isset($link['nav']) and $nav == $link['nav']) {
                                                    echo 'active';
                                                }
                                                ?>">
                                                    <a href="{pathadmin}<?php echo $link['href'] ?>"  ><i class="fa <?php echo $link['icon']; ?> sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide"><?php echo $link['title']; ?></span></a>
                                                </li>
                                                <?php
                                            } else {
                                                ?>
                                                <li class="<?php
                                                if (isset($link['nav']) and $nav == $link['nav']) {
                                                    echo 'active';
                                                }
                                                ?>">
                                                    <a href="#" class="sidebar-nav-menu"><i class="fa fa-chevron-left sidebar-nav-indicator sidebar-nav-mini-hide"></i><i class="fa <?php echo $link['icon']; ?> sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide"><?php echo $link['title']; ?></span></a>
                                                    <ul>



                                                        <?php
                                                        foreach ($link['sub'] as $sub_link) {
                                                            $haveaccess = false;
                                                            if (!(isset($sub_link['onlyroot']) and is_bool($sub_link['onlyroot']))) {
                                                                $sub_link['onlyroot'] = false;
                                                            }
                                                            if ($sub_link['onlyroot'] == true and AdminAuth::isRoot()) {
                                                                $haveaccess = true;
                                                            } else {
                                                                if (AdminAuth::have($sub_link['name_rule'])) {
                                                                    $haveaccess = true;
                                                                }
                                                            }
                                                            if ($haveaccess) {
                                                                ?>
                                                                <li  >

                                                                    <a class="<?php
                                                                    if (isset($sub_link['nav']) and $subnav == $sub_link['nav']) {
                                                                        echo 'active';
                                                                    }
                                                                    ?>" href="{pathadmin}<?php echo $sub_link['href'] ?>"  ><i class="fa <?php echo $sub_link['icon'] ?> sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide"><?php echo $sub_link['title'] ?></span></a>
                                                                </li>
                                                                <?php
                                                            }
                                                        }
                                                        ?>



                                                    </ul>
                                                </li>
                                                <?php
                                            }
                                        }
                                    }
                                }
                                ?>
                                <li class="<?php
                                if ($nav == "setup") {
                                    echo 'active';
                                }
                                ?>">
                                    <a href="#" class="sidebar-nav-menu"><i class="fa fa-chevron-left sidebar-nav-indicator sidebar-nav-mini-hide"></i><i class="fa fa-cogs sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide">Настройки сайта</span></a>
                                    <ul>



                                        <?php
                                        if (AdminAuth::have("setup_main") or AdminAuth::have("setup_all")) {
                                            ?>
                                            <li  >

                                                <a class="<?php
                                                if ($subnav == "meta") {
                                                    echo 'active';
                                                }
                                                ?>" href="{pathadmin}setup/index"  ><i class="fa fa-cog sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide">Главная страница</span></a>
                                            </li>
                                            <?php
                                        }
                                        ?>
                                        <?php
                                        if (AdminAuth::have("setup_examples") or AdminAuth::have("setup_all")) {
                                            ?>

                                            <li  >
                                                <a class="<?php
                                                if ($subnav == "template") {
                                                    echo 'active';
                                                }
                                                ?>" href="{pathadmin}setup/template"  ><i class="fa fa-cog sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide">Примеры страниц</span></a>
                                            </li>
                                            <?php
                                        }
                                        ?>
                                        <?php
                                        if (AdminAuth::isRoot()) {
                                            ?>
                                            <li  >
                                                <a class="<?php
                                                if ($subnav == "update") {
                                                    echo 'active';
                                                }
                                                ?>" href="{pathadmin}setup/update"  ><i class="fa fa-cogs sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide">Обновления</span></a>
                                            </li>
                                            <?php ?>
                                            <li >
                                                <a class = "<?php
                                                if ($subnav == "install") {
                                                    echo 'active';
                                                }
                                                ?>" href = "{pathadmin}setup/install" ><i class = "fa fa-cogs sidebar-nav-icon"></i><span class = "sidebar-nav-mini-hide">Установка шаблонов</span></a>
                                            </li>
                                            <?php
                                        }
                                        ?>

                                    </ul>
                                </li>
                                <?php
                                if (AdminAuth::have("api")) {
                                    ?>
                                    <li class="<?php
                                    if ($nav == "api") {
                                        echo 'active';
                                    }
                                    ?>">
                                        <a href="{pathadmin}api/index"  ><i class="fa fa-cog sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide">API</span></a>
                                    </li>
                                    <?php
                                }
                                ?>
                                <?php
                                if (AdminAuth::have("files")) {
                                    ?>
                                    <li class="<?php
                                    if ($nav == "files") {
                                        echo 'active';
                                    }
                                    ?>">
                                        <a href="{pathadmin}files/index"  ><i class="fa fa-files-o sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide">Файлы</span></a>
                                    </li>
                                    <?php
                                }
                                ?>
                                <?php
                                if (AdminAuth::have("routes_all") or AdminAuth::have("routes_see")) {
                                    ?>

                                    <li class="<?php
                                    if ($nav == "routes") {
                                        echo 'active';
                                    }
                                    ?>">
                                        <a href="{pathadmin}routes/index"  ><i class="fa fa-globe sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide">SEO</span></a>
                                    </li>
                                    <?php
                                }
                                ?>

                                <?php
                                if (AdminAuth::have("mailer")) {
                                    ?>

                                    <li class="<?php
                                    if ($nav == "email") {
                                        echo 'active';
                                    }
                                    ?>">

                                        <a href="{pathadmin}mailer/config/index"  ><i class="fa fa fa-envelope sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide">Настройка  email</span></a>
                                    </li>
                                    <?php
                                }
                                ?>

                                <?php
                                if (AdminAuth::have("admin")) {
                                    ?>
                                    <li class="<?php
                                    if ($nav == "admins") {
                                        echo 'active';
                                    }
                                    ?>">
                                        <a href="{pathadmin}admins/list/index"  ><i class="fa fa-users sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide">Администраторы</span></a>
                                    </li>
                                    <?php
                                }
                                if (\setup\models\SetupModel::isSupport() and AdminAuth::isRoot()) {
                                    ?>
                                    <li class="<?php
                                    if ($nav == "support") {
                                        echo 'active';
                                    }
                                    ?>">
                                        <a href="{pathadmin}setup/support/index"  ><i class="fa fa-support sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide">Тех.поддержка</span></a>
                                    </li>   
                                    <?php
                                }
                                ?>
                                <li class="" style="display:none;">
                                    <a href="#" class="sidebar-nav-menu"><i class="fa fa-chevron-left sidebar-nav-indicator sidebar-nav-mini-hide"></i><i class="fa fa-cog sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide">Настройки</span></a>
                                    <ul>



                                        <li>
                                            <a href="{pathadmin}admins/list/index"  ><i class="fa fa-users sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide">Администраторы</span></a>
                                        </li>




                                    </ul>
                                </li>


                                <li  >
                                    <a href="{pathadmin}admins/logout"  ><i class="fa fa fa-sign-out sidebar-nav-icon"></i><span class="sidebar-nav-mini-hide">Выход</span></a>
                                </li>

                            </ul>
                            <!-- END Sidebar Navigation -->

                            <!-- Color Themes -->
                            <!-- Preview a theme on a page functionality can be found in js/app.js - colorThemePreview() -->

                            <!-- END Color Themes -->
                        </div>
                        <!-- END Sidebar Content -->
                    </div>
                    <!-- END Wrapper for scrolling functionality -->

                    <!-- Sidebar Extra Info -->

                    <!-- END Sidebar Extra Info -->
                </div>
                <!-- END Main Sidebar -->

                <!-- Main Container -->
                <div id="main-container">

                    <!-- Header -->
                    <!-- In the PHP version you can set the following options from inc/config file -->
                    <!--
                        Available header.navbar classes:

                        'navbar-default'            for the default light header
                        'navbar-inverse'            for an alternative dark header

                        'navbar-fixed-top'          for a top fixed header (fixed main sidebar with scroll will be auto initialized, functionality can be found in js/app.js - handleSidebar())
                            'header-fixed-top'      has to be added on #page-container only if the class 'navbar-fixed-top' was added

                        'navbar-fixed-bottom'       for a bottom fixed header (fixed main sidebar with scroll will be auto initialized, functionality can be found in js/app.js - handleSidebar()))
                            'header-fixed-bottom'   has to be added on #page-container only if the class 'navbar-fixed-bottom' was added
                    -->
                    <header class="navbar navbar-inverse navbar-fixed-top">
                        <!-- Left Header Navigation -->
                        <ul class="nav navbar-nav-custom">
                            <!-- Main Sidebar Toggle Button -->
                            <li>
                                <a href="javascript:void(0)" onclick="App.sidebar('toggle-sidebar');this.blur();">
                                    <i class="fa fa-ellipsis-v fa-fw animation-fadeInRight" id="sidebar-toggle-mini"></i>
                                    <i class="fa fa-bars fa-fw animation-fadeInRight" id="sidebar-toggle-full"></i>
                                </a>
                            </li>



                            <?php
                            if (!AdminAuth::isRoot()) {
                                ?> 
                                <li>
                                    <a href="{pathadmin}admins/edit" >
                                        Изменить пароль
                                    </a>
                                </li>
                                <?php
                            }
                            ?>
                            <li>
                                <a href="{pathadmin}admins/logout" >
                                    <i class=" fa fa-sign-out"></i> Выход
                                </a>
                            </li>


                            <!-- END Main Sidebar Toggle Button -->

                            <!-- Header Link -->

                            <!-- END Header Link -->
                        </ul>
                        <!-- END Left Header Navigation -->

                        <!-- Right Header Navigation -->

                        <!-- END Right Header Navigation -->
                    </header>
                    <!-- END Header -->

                    <!-- Page content -->
                    <div id="page-content">
                        <!-- Page Header -->
                        <?php
                        if ($this->isdanger == true) {
                            ?>
                            <div class="alert alert-danger">
                                <p>УДАЛИТЕ ФАЙЛ!</p>  
                                <p><?php echo $this->needfile; ?></p>

                            </div>
                            <?php
                        }
                        if (isset($this->plugin)) {
                            echo $this->plugin;
                        } else {
                            echo \plugsystem\GlobalParams::render("index_page", array());
                        }
                        ?>
                        <!-- END Example Block -->
                    </div>

                    <!-- END Page Content -->
                </div>
                <!-- END Main Container -->
            </div>
            <!-- END Page Container -->
        </div>
        <!-- END Page Wrapper -->

        <!-- jQuery, Bootstrap, jQuery plugins and Custom JS code -->
        <script src="{asset}js/vendor/jquery-2.2.4.min.js"></script>
        <script src="{asset}js/vendor/bootstrap.min.js"></script>
        <script src="{asset}js/plugins.js"></script>
        <script src="{asset}js/app.js"></script>

        <link rel="stylesheet" type="text/css" href="//ajax.googleapis.com/ajax/libs/jqueryui/1.11.4/themes/smoothness/jquery-ui.css" />
        <script type="text/javascript" src="//ajax.googleapis.com/ajax/libs/jqueryui/1.11.4/jquery-ui.min.js"></script>
        <script type="text/javascript" src="{asset}filemanager/js/elfinder.min.js"></script>
        <-- Import Trumbowyg -->
        <script src="{asset}js/newgui/dist/trumbowyg.min.js"></script>

        <-- Import Trumbowyg plugins... -->
<!--        <script src="{asset}js/newgui/plugins/upload/trumbowyg.cleanpaste.min.js"></script>
        <script src="{asset}js/newgui/plugins/upload/trumbowyg.pasteimage.min.js"></script>-->

        <-- Init Trumbowyg -->
        <script>
                                    // Doing this in a loaded JS file is better, I put this here for simplicity

        </script>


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
