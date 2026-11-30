<html>
    <title><?php echo \plugsystem\GlobalParams::getTitle(); ?></title>
    <meta type="keywords" content="<?php echo \plugsystem\GlobalParams::getKeywords(); ?>">
    <meta type="description" content="<?php echo \plugsystem\GlobalParams::getKeywords(); ?>">


    <body>
        <?php
        echo $this->plugin;
        ?>

        <footer>
            <?php
            echo $this->footer;
            ?>
        </footer>
    </body>
</html>