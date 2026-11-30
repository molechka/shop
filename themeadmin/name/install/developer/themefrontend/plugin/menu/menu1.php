<ul class="nav navbar-nav">
    <?php
    if (count($this->links)) {
        foreach ($this->links as $link) {
            if (isset($link["childrens"])) {
                ?>
                <li class="dropdown <?php
                if ($link['choose']) {
                    echo 'active';
                }
                ?>">
                    <a href="<?php echo $link['link']; ?>" target='<?php echo $link['target']; ?>' class=" dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"><?php echo $link['title']; ?></a>
                    <ul class="dropdown-menu">
                        <?php
                        foreach ($link['childrens'] as $sublink) {
                            ?>
                            <li class='<?php
                            if ($sublink['choose']) {
                                echo 'active';
                            }
                            ?>'><a href="<?php echo $sublink['link']; ?>" target="<?php echo $sublink['target']; ?>"><?php echo $sublink['title']; ?></a></li>
                                <?php
                            }
                            ?>

                    </ul>
                </li>
                <?php
            } else {
                ?>
                <li class="<?php
                if ($link['choose']) {
                    echo 'active';
                }
                ?>">
                    <a href="<?php echo $link['link']; ?>" target='<?php echo $link['target']; ?>'  ><?php echo $link['title']; ?></a>

                </li>
                <?php
            }
        }
    }
    ?>

</ul>

