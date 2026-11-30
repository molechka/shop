<div class="page-title cooperation-title">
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

<div class="section">
    <div class="container">
        <div class="title fadeInRight wow">
            <h2><?php echo $this->document['subtitle_val']; ?></h2>
        </div><!-- //.title -->
        <div class="text-article fadeInRight wow">
            <?php echo $this->document['content_val']; ?>
        </div><!-- //.text-article -->
    </div><!-- //.container -->
</div><!-- //.section -->
<?php echo $this->document['content2_val']; ?>