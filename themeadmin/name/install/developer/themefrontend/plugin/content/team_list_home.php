<div class="section team-wrap">
    <div class="container">
        <div class="title fadeInRight wow">
            <h2>Наша команда</h2>
            <blockquote>Тут работают лучшие из лучших</blockquote>
        </div><!-- //.title -->
        <a href="#" class="text-link" target="_blank">Вакансии</a>
        <div class="owl-carousel owl-theme fadeInUp wow" id="ourTeam"><?php
            if (count($this->rows)) {
                foreach ($this->rows as $row) {
                    ?>

                    <div class="team-item">
                        <img   src="<?php echo $row['photo_val']; ?>" alt="">
                        <div class="overlay">
                            <div class="box">
                                <h4><?php echo $row['name_val']; ?></h4>
                                <p><?php echo $row['job_val']; ?></p>
                                <p>
                                    <span>Возраст:</span><?php echo $row['age_val']; ?> лет<br>
                                    <span>Специалист:</span> <?php echo $row['specialist_val']; ?><br>
                                    <span>Опыт:</span> <?php echo $row['xperience_val']; ?>
                                </p>
                                <a href="/content/team/<?php echo $row['last_id']; ?>" target="_blank" >ПЕРЕЙТИ</a>
                            </div> 
                        </div> 
                    </div><?php
                }
            }
            ?></div><!-- //.owl-carousel -->
        <a href="/content/team/index" class="btn-more fadeInRight wow" >ПОДРОБНЕЕ</a><!-- //.row -->
    </div><!-- //.container -->
</div><!-- //.section team-wrap -->