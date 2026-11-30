<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/">Главная</a></li>
        <li class="breadcrumb-item active" aria-current="page">Личный кабинет</li>
    </ol>
</nav>
<div class="col-md-12">
    <h2>История заказов</h2>
    <?php
    if (count($this->rows)) {
        ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Номер заказа</th>
                    <th>Сумма заказа</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($this->rows as $row) {
                    ?>
                    <tr>
                        <td><?php echo $row['last_id']; ?></td>
                        <td><?php echo $row['price']; ?> <i class="fas fa-ruble-sign"></i></td>
                        <td><a href="/user/lk/show/<?php echo $row['last_id']; ?>">Посмотреть детали</a></td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
        <?php echo $this->pages; ?>
        <?php
    }
    ?>
</div>
