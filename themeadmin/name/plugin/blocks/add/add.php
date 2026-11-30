<ol class="breadcrumb">

    <li><a href="{pathadmin}blocks/index">Все блоки</a></li>
    <li class="active">Добавить блок</li>
</ol>
<div class="block">
    <!-- Example Title -->
    <div class="block-title">
        <div class="block-options pull-right">
            <div class="btn-group">


            </div>
        </div>
        <h2>Добавить блок</h2>

    </div>
    <!-- END Example Title -->
    <form action="{pathadmin}blocks/add/ajaxadd" class="ajaxsend" method="POST">
        <!-- Example Content -->
        <table class="table">
            <tr>
                <td>Название блока</td>
                <td><input type='text' name='title' class='form-control' required></td>
            </tr>
            <tr>
                <td>Тип</td>
                <td><select class='form-control choosetype' name='type'>
                        <option    value='html'>Показывать HTML </option>
                        <?php
                        if (count($this->types)) {
                            foreach ($this->types as $type) {
                                ?>
                                <option   value='<?php echo $type['id'] ?>'><?php echo $type['title']; ?></option> 
                                <?php
                            }
                        }
                        ?>
                    </select></td>
            </tr>
            <tr class='field_html'>
                <td>HTML</td>
                <td><textarea name="html" class='form-control tiny'></textarea></td>
            </tr>

        </table>
        <div class=' field_others'></div>
        <table class="table">
            <tr>
                <td><button type="submit" name="_csrf" value="<?php echo $this->_csrf; ?>" class="btn btn-primary" >Добавить блок</button></td>
            </tr>
        </table>
    </form>
</div>
