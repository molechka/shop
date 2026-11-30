<div class="section about-wrap">
    <div class="container">
        <div class="title">
            <h2><?php echo $this->document['title_val']; ?></h2>
            <blockquote><?php echo $this->document['subtitle_val']; ?></blockquote>
        </div><!-- //.title -->
        <div class="text fadeInRight wow">
            <?php echo $this->document['anonce_val']; ?>
        </div><!-- //.text -->
        <a href="/content/others/<?php echo $this->document['last_id']; ?>" class="btn-more fadeInRight wow" target="_blank">ПОДРОБНЕЕ</a><!-- //.row -->
    </div><!-- //.container -->
</div><!-- //.about-wrap -->