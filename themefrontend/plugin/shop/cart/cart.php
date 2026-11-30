<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/">Главная</a></li>
        <li class="breadcrumb-item active" aria-current="page">Корзина</li>
    </ol>
</nav>
<?php
if (!isset($this->cart)) {
    ?>
    <div class="alert alert-danger">
        <p>Ваша корзина пуста!</p>
    </div>
    <?php
} else {
    ?>
    <div class="col-md-12">
        <form action="/shop/cart/update" method="POST">
            <table class="table">
                <thead>
                    <tr>
                        <th>Товар</th>
                        <th>Кол-во</th>
                        <th>Цена за ед.</th>
                        <th>Общая цена</th>
                        <th></th>

                    </tr>
                </thead>
                <?php
                foreach ($this->cart as $item) {
                    ?>
                    <tr>
                        <td><a href="/shop/item/<?php echo $item['last_id']; ?>"><?php echo $item['title']; ?></a></td>
                        <td><input type="number" name="item_<?php echo $item['last_id']; ?>" value="<?php echo $item['count']; ?>" class="form-control"></td>
                        <td><?php echo $item['price']; ?> <i class="fas fa-ruble-sign"></i></td>
                        <td><?php echo $item['subtotal']; ?> <i class="fas fa-ruble-sign"></i></td>
                        <td><a href="/shop/cart/remove/<?php echo $item['last_id']; ?>"><i class="fas fa-trash-alt"></i></a></td>
                    </tr>
                    <?php
                }
                ?>
                <tr>
                    <td ></td>
                    <td></td>
                    <td>Итого</td>
                    <td><?php echo $this->cart_total; ?> <i class="fas fa-ruble-sign"></i></td>
                    <td></td>
                </tr>
                <tr>
                    <td ></td>
                    <td></td>
                    <td></td>
                    <td><button type="submit" class="btn btn-danger" name="_csrf" value="<?php echo $this->_csrf; ?>">Сохранить</button></td>
                    <td></td>
                </tr>
            </table>
        </form>
    </div>


    <div class="row">
        <div class="col-md-6">
            <?php
            if (isset($this->addrs) and is_array($this->addrs) and count($this->addrs)) {
                ?>
                <div class="form-group">
                    <label for="InputSelect">Выберите адрес </label>
                    <select class="form-control choose_addr" id="InputSelect" >
                        <option ></option>
                        <?php
                        foreach ($this->addrs as $addr) {
                            ?>
                            <option data-addr="<?php echo $addr['addr']; ?>"  value="<?php echo $addr['last_id'] ?>"> <?php echo $addr['addr']; ?></option>
                            <?php
                        }
                        ?>
                    </select>
                </div>
                <?php
            }
            ?>
        </div>
        <div class="col-md-5">
            <?php
            if (isset($this->phones) and is_array($this->phones) and count($this->phones)) {
                ?>
                <div class="form-group">
                    <label for="InputSelect">Выберите телефон </label>
                    <select class="form-control choose_phone" id="InputSelect" >
                        <option ></option>
                        <?php
                        foreach ($this->phones as $phone) {
                            ?>
                            <option data-phone="<?php echo $phone['phone']; ?>"   value="<?php echo $phone['last_id'] ?>"> <?php echo $phone['phone']; ?></option>
                            <?php
                        }
                        ?>
                    </select>
                </div>
                <?php
            }
            ?>
        </div>
    </div>


    <form action="/shop/cart/create" method="POST">
        <div class="row">

            <div class="col-md-4">
                <div class="form-group">
                    <label for="InputPhone">Телефон</label>
                    <input type="tel" name="phone" value="<?php echo $this->phone_default; ?>" required  class="form-control" id="InputPhone"   placeholder="Введите телефон">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="InputAddr">Адрес</label>
                    <input type="text" name="addr" required value="<?php echo $this->addr_default; ?>"  class="form-control" id="InputAddr"   placeholder="Введите адрес">
                </div>
            </div>
            <div class="col-md-4 pt-4">
                <button type="submit" class="btn btn-primary " name="_csrf" value="<?php echo $this->_csrf; ?>">Оформить заказ</button>

            </div>





        </div>
    </form>
    <?php
}
?>
