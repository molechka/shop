<ol class="breadcrumb">


    <li class="active">Создание коллекции</li>
</ol>
<div class="block">
    <!-- Example Title -->
    <div class="block-title">
        <div class="block-options pull-right">

        </div>
        <h2>Добавление коллекции </h2>
    </div>
    <!-- END Example Title -->

    <!-- Example Content -->
    <form action="{pathadmin}mg/collections/ajaxadd" class="ajaxsend" method="POST">
        <table class="table">
            <tr>
                <td>Имя коллекции(a-Z)</td>
                <td><input type="text" name="name" class="form-control" required></td>
            </tr>
            <tr>
                <td>Заголовок таблицы(любые буквы)</td>
                <td><input type="text" name="title" class="form-control" required></td>
            </tr>
            <tr>
                <td>Количество на 1 странице</td>
                <td><input type="number" name="count" min="0" class="form-control" required></td>
            </tr>

            <tr>
                <td colspan="2"><strong>Поля в коллекции</strong>:</td>
            </tr>
            <tr class="tr_add_field">
                <td>
                    <select class="form-control table_field" name="field" >
                        <?php
                        if (count($this->fields)) {
                            foreach ($this->fields as $field) {
                                ?>
                                <option value="<?php echo $field['name']; ?>"><?php echo $field['title']; ?></option>
                                <?php
                            }
                        }
                        ?>
                    </select>
                </td>
                <td>
                    <a href="#" data-next="0" data-link="mg/collections/field/" class="btn btn-success addfield"><i class="fa fa-plus"></i> поле</a>
                </td>
            </tr>



            <tr><td></td>
                <td><button class="btn btn-danger btn_add_table" disabled name="_csrf" value="<?php echo $this->_csrf ?>">Создать коллекцию</button></td>
            </tr>
        </table>
    </form>

</div>
