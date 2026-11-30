<div class="page-title cooperation-title">
    <div class="container">
        <div class="text">
            <h1><?php echo $this->document['title']; ?></h1>
            <ul class="list-unstyled list-inline">
                <li><a href="/">Главная</a></li>
                <li>/</li>
                <li class="current"><?php echo $this->document['title_val']; ?></li>
            </ul>
        </div><!-- //.text -->
    </div><!-- //.container -->
</div><!-- //.page-title -->

<div class="section">
    <div class="container">
        <div class="title fadeInRight wow">
            <h2><?php echo $this->document['subtitle_val']; ?></h2>
        </div><!-- //.title -->
        <div class="text-article fadeInRight wow">
            <?php
            echo $this->document['content_val'];
            ?>
        </div><!-- //.text-article -->
    </div><!-- //.container -->
</div><!-- //.section -->
[block11]

[block12]



[block13]

<div class="section">
    <div class="container">
        <?php
        echo $this->document['content2_val'];
        ?>
    </div><!-- //.container -->
</div><!-- //.section -->

[block9]

[block14]

[block15]