<?php
if (isset($this->category)) {
    ?>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Все товары</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?php echo $this->category['title']; ?></li>
        </ol>
    </nav>
    <?php
}
?>
<div class="col-md-12">
    [block32]
</div>
<div class="row">
    <div class="col-md-4">
        <?php
        if (!(isset($this->category))) {
            ?>
            <p><strong>Категории</strong></p>
            <ul class="nav flex-column">
                <?php
                if (count($this->categorys)) {
                    foreach ($this->categorys as $cat) {
                        $class = "";
                        if (isset($this->category) and $cat['last_id'] == $this->category['last_id']) {
                            $class = "active";
                        }
                        ?>
                        <li class="nav-item ">
                            <a class="nav-link <?php echo $class;
                        ?>" href="/shop/<?php echo $cat['last_id']; ?>"><?php echo $cat['title']; ?></a>
                        </li>
                        <?php
                    }
                }
                ?>



            </ul>
            <hr>
            <?php
        }
        ?>

        <form action="" method="GET">
            <?php
            if (isset($this->get_vars['q']) and is_string($this->get_vars['q']) and strlen($this->get_vars['q']) > 0) {
                ?>
                <input type="text" name="q" value="<?php echo $this->get_vars['q']; ?>"/>
                <?php
            }
            ?>
            <p><strong>Цвет</strong></p>
            <?php
            if (count($this->colors)) {
                foreach ($this->colors as $color) {
                    $checked = "";
                    if (isset($this->get_vars['colors']) and is_array($this->get_vars['colors']) and in_array($color['last_id'], $this->get_vars['colors'])) {
                        $checked = "checked";
                    }
                    ?>
                    <p><?php echo $color['title']; ?> <span class="label" style="background-color:<?php echo $color['color']; ?>">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span> <input class="colors" type="checkbox" <?php echo $checked; ?> value="<?php echo $color['last_id']; ?>" name="colors[]"></p>
                    <?php
                }
            }
            ?>
            <p><button type="button"  class="enablecolors btn">Выбрать все цвета</button></p>
            <p><button type="button" class="disablecolors btn">Сбросить все цвета</button></p>
            <hr>
            <p><strong>Размер</strong></p>
            <?php
            if (count($this->sizes)) {
                foreach ($this->sizes as $size) {
                    $checked = "";
                    if (isset($this->get_vars['sizes']) and is_array($this->get_vars['sizes']) and in_array($size['last_id'], $this->get_vars['sizes'])) {
                        $checked = "checked";
                    }
                    ?>
                    <p><?php echo $size['title']; ?> <input class="sizes" type="checkbox" <?php echo $checked; ?> value="<?php echo $size['last_id']; ?>" name="sizes[]"></p>
                    <?php
                }
            }
            ?>
            <p><button type="button"  class="enablesize btn">Выбрать все размеры</button></p>
            <p><button type="button" class="disablesize btn">Сбросить все размеры</button></p>
            <hr>
            <p>Цена от <input type="number" step="0.01" class="form-control" maxlength="20" value="<?php
                if (isset($this->get_vars['price_from'])) {
                    echo $this->get_vars['price_from'];
                }
                ?>" name="price_from" ></p>
            <p>Цена до <input type="number" step="0.01" class="form-control" name="price_to" maxlength="20" value="<?php
                if (isset($this->get_vars['price_to'])) {
                    echo $this->get_vars['price_to'];
                }
                ?>" ></p>
            <p><button type="submit" class="btn btn-primary">Найти</button></p>
        </form>
    </div>
    <div class="col-md-8">
        <div class="row">

            <?php
            if (count($this->rows)) {
                foreach ($this->rows as $row) {
                    ?>
                    <div class="col-md-4">
                        <a href="/shop/item/<?php echo $row['last_id']; ?>">
                            <img class="img img-thumbnail" src="<?php echo $row['image']; ?>" >
                            <p><?php echo $row['title']; ?></p>
                            <?php
                            if (isset($row['price'])) {
                                ?>
                                <p><span class="label label-primary"><?php echo $row['price']; ?> р.</span></p>
                                <?php
                            }
                            ?>
                        </a>
                    </div>
                    <?php
                }
            }
            ?>
        </div>
        <div class="row"><?php echo $this->pages; ?></div>
    </div>
</div>
