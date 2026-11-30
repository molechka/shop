<?php
if (count($this->links)) {
    ?>
    <ul class="list-unstyled text-list">
        <?php
        foreach ($this->links as $link) {
            ?>
            <li><a href="<?php echo $link['link']; ?>" target="<?php echo $link['target']; ?>"><?php echo $link['title']; ?></a></li>
            <?php
        }
        ?>


    </ul>
    <?php
}
?>