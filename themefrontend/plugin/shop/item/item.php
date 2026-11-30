<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/">Все товары</a></li>
        <li class="breadcrumb-item"><a href="/shop/<?php echo $this->item['category'] ?>"><?php echo $this->item['category_title']; ?></a></li>
        <li class="breadcrumb-item active" aria-current="page"><?php echo $this->item['title']; ?></li>
    </ol>
</nav>
<div class="col-md-12">

    <div class="row">
        <div class="col-md-8">
            <div class="row">
                <img src="<?php echo $this->item['image'] ?>" class="main_img img img-thumbnail">
                <div class="row">
                    <div class="col-md-3">
                        <img   src="<?php echo $this->item['image'] ?>" class="change_main_img  img img-thumbnail">
                    </div>
                    <?php
                    if (count($this->item['photos'])) {
                        foreach ($this->item['photos'] as $photo) {
                            ?>
                            <div class="col-md-3">
                                <img  src="<?php echo $photo['file']; ?>" class=" change_main_img img img-thumbnail">
                            </div>
                            <?php
                        }
                    }
                    ?>

                </div>  
            </div>
        </div>
        <div class="col-md-4">
            <h2><?php echo $this->item['title']; ?></h2>
            <?php
            if (isset($this->item['colors']) and count($this->item['colors'])) {
                ?>
                <p>Цвета:
                    <?php
                    foreach ($this->item['colors'] as $color) {
                        ?>
                        <span class="label" style="background-color:<?php echo $color['color']; ?>">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>&nbsp;&nbsp;
                        <?php
                    }
                    ?></p>
                <?php
            }
            ?>
            <?php
            if (isset($this->item['sizes']) and count($this->item['sizes'])) {
                ?>
                <p>Размеры:
                    <?php
                    foreach ($this->item['sizes'] as $size) {
                        ?>
                        <?php echo $size['title']; ?>,
                        <?php
                    }
                    ?></p>
                <?php
            }
            ?>
            <?php
            if (isset($this->item['params']) and count($this->item['params']) > 0) {
                ?>
                <p>Параметры:<?php echo implode(",", $this->item['params']); ?></p>
                <?php
            }
            ?>
            <?php
            if (isset($this->item['price'])) {
                ?>
                <p><span class="label label-primary"><?php echo $this->item['price']; ?> р.</span></p>

                <form action="/shop/cart/add/<?php echo $this->item['last_id']; ?>" method="GET">



                    <div class="form-group">
                        <label for="exampleCount">Количество</label>
                        <input type="number" name="count" required class="form-control" id="exampleCount" placeholder="Введите количество">
                    </div>


                    <button type="submit" class="btn btn-primary"  >Добавить в корзину</button>
                </form>  
                <?php
            }
            ?>
        </div>
    </div>
    <?php
    if (count($this->last_views)) {
        ?>
        <h4>Вы недавно смотрели <?php echo count($this->last_views); ?></h4>
        <div class="row">

            <?php
            if (count($this->last_views)) {
                foreach ($this->last_views as $row) {
                    $image = $row['image'];
                    if (filter_var($url, FILTER_VALIDATE_URL) === FALSE) {
                        $image = \files\ImageResizer::crop($row['image'], 170, 170);
                    }
                    ?>
                    <div class="col-md-3">
                        <a href="/shop/item/<?php echo $row['last_id']; ?>">
                            <img class="img img-thumbnail" style="width:170px;height:170px;"   src="<?php echo $image; ?>" >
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
        <?php
    }
    ?>
</div>

