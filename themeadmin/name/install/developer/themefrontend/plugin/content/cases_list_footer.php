<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 footer-col">
    <h4>кейсы</h4>
    <?php
    if (count($this->rows)) {
        ?>
        <ul class="footer-cases list-unstyled">
            <?php
            foreach ($this->rows as $row) {
                ?>

                <li><a href="#"><img src="<?php echo $row['image']; ?>" alt=""></a></li>


                <?php
            }
            ?>
        </ul>
        <?php
    }
    ?>

</div>