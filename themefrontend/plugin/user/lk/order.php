<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/">Главная</a></li>
        <li class="breadcrumb-item"><a href="/user/lk/index">Личный кабинет</a></li>
        <li class="breadcrumb-item active" aria-current="page">Заказ #<?php echo $this->order['last_id']; ?></li>
    </ol>
</nav>
<div class="col-md-12">
    <table class="table">
        <tr>
            <td>Телефон</td>
            <td><?php echo $this->order['phone']; ?></td>
        </tr>   
        <tr>
            <td>Адрес</td>
            <td><?php echo $this->order['addr']; ?></td>
        </tr> 
        <table class="table">
            <thead>
                <tr>
                    <th>Товар</th>
                    <th>Кол-во</th>
                    <th>Цена за ед.</th>
                    <th>Общая цена</th>


                </tr>
            </thead>
            <?php
            foreach ($this->order['items'] as $item) {
                ?>
                <tr>
                    <td><a href="/shop/item/<?php echo $item['last_id']; ?>"><?php echo $item['title']; ?></a></td>
                    <td><?php echo $item['count']; ?></td>
                    <td><?php echo $item['price']; ?> <i class="fas fa-ruble-sign"></i></td>
                    <td><?php echo $item['subtotal']; ?> <i class="fas fa-ruble-sign"></i></td>

                </tr>
                <?php
            }
            ?>
            <tr>
                <td ></td>
                <td></td>
                <td>Итого</td>
                <td><?php echo $this->order['price']; ?> <i class="fas fa-ruble-sign"></i></td>
                <td></td>
            </tr>

        </table>
    </table>
</div>
