<h3><?php echo $this->block['title']; ?></h3>
<ul class="list-unstyled popular-tags">
    <?php
    if (count($this->rows)) {

        $arrays = array_chunk($this->rows, 8);
        foreach ($arrays[0] as $row) {
            ?>
            <li><a href="/content/tags/<?php echo $row['last_id']; ?>"><?php echo $row['tag'] ?></a></li>
            <?php
        }
        unset($arrays[0]);
        $more = false;
        $array = array_values($arrays);
        if (count($arrays)) {
            $more = true;
            foreach ($arrays as $arr) {
                ?>
                <ul class="list-unstyled popular-tags collapse" id="tagsMore">
                    <?php
                    foreach ($arr as $tag) {
                        ?>
                        <li><a href="/content/tags/<?php echo $row['last_id']; ?>"><?php echo $row['tag']; ?></a></li>
                        <?php
                    }
                    ?>


                </ul>
                <?php
            }
        }
    }
    ?>



    <?php
    if ($more) {
        ?>
        <li><a role="button" data-toggle="collapse" href="#tagsMore" aria-expanded="false" aria-controls="tagsMore">...</a></li>
        <?php
    }
    ?>
</ul>