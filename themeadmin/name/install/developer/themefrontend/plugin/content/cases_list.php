<h2>кейсы</h2>
<?php
if (count($this->rows)) {
    $arrays = array_chunk($this->rows, 8);
}
?>
<div class="cases-visible">
    <div class="row">
        <?php
        foreach ($arrays[0] as $row) {
            ?>
            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                <div class="cases-item">
                    <img src="<?php echo $row['image_val']; ?>" alt="" class="img-responsive">
                    <p><?php echo $row['title_val']; ?></p>
                    <a href="<?php echo $row['link_val']; ?>" class="btn-purple" target="_blank">ПОДРОБНЕЕ</a>
                </div><!-- //.cases-item -->
            </div><!-- //.col-* -->
            <?php
        }
        ?>

    </div><!-- //.row -->
</div><!-- //.cases-visible -->
<?php
if (isset($arrays[1])) {
    unset($arrays[0]);
    $arrays = array_values($arrays);
    ?>
    <div class="cases-hidden collapse" id="moreCases">
        <div class="row">
            <?php
            foreach ($arrays as $arr) {

                foreach ($arr as $row) {
                    ?>
                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                        <div class="cases-item">
                            <img src="<?php echo $row['image_val']; ?>" alt="" class="img-responsive">
                            <p><?php echo $row['title_val']; ?></p>
                            <a href="<?php echo $row['link_val']; ?>" class="btn-purple" target="_blank">ПОДРОБНЕЕ</a>
                        </div><!-- //.cases-item -->
                    </div>
                    <?php
                }
            }
            ?>
            <!-- //.col-* -->

        </div><!-- //.row -->
    </div><!-- //.cases-hidden -->
    <div class="more-something more-cases">
        <a href="#moreCases" class="collapsed" data-toggle="collapse" aria-expanded="false" aria-controls="moreCases"><span class="text-control"></span><span class="caret-control"></span></a>
    </div><!-- //.more-cases --> 
    <?php
}
?>
                        