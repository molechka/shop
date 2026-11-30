<ol class="breadcrumb">

    <li><a href="{pathadmin}share/index">Авто-sharing шаблоны</a></li>
    <li class="active">Редактирование шаблона</li>
</ol>

<div class="block">
    <!-- Example Title -->
    <div class="block-title">
        <div class="block-options pull-right">
            <div class="btn-group">


            </div>
        </div>
        <h2>Редактирование шаблона</h2>
    </div>
    <!-- END Example Title -->

    <form action="{pathadmin}share/doedit/<?php echo $this->key; ?>" method="POST">
        <table class="table">
            <tr>
                <td>
                    Название шаблона    
                </td>
                <td><input type="text" name="title" value="<?php echo $this->row['title']; ?>" class="form-control"></td>
            </tr>
            <tr>
                <td>Тип публикации</td>
                <td>
                    <select name="type_publish">
                        <option <?php
                        if ($this->row['type_publish'] == "link") {
                            echo 'selected';
                        }
                        ?> value="link">Только ссылка</option> 
                        <option <?php
                        if ($this->row['type_publish'] == "textlink") {
                            echo 'selected';
                        }
                        ?> value="textlink">Текст и ссылка</option>
                        <option <?php
                        if ($this->row['type_publish'] == "text") {
                            echo 'selected';
                        }
                        ?> value="text">Только текст</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Перечислите через запятую поля в которых хранится изображения</td>   
                <td><textarea name="photos_field" class="form-control"><?php echo $this->row['photos_field']; ?></textarea></td>
            </tr>
            <tr>
                <td>Шаблон публикации</td>   
                <td>
                    Поля заключайте между [field]
                    например если поле anonce вписывайте [anonce]
                </td>
            </tr>
            <tr>
                <td></td>
                <td><textarea name="text_field" class="form-control"><?php echo $this->row['text_field']; ?></textarea></td>
            </tr>
            <tr>
                <td>Тип шаблона</td>
                <td>
                    <?php echo $this->row['type']; ?>
                </td>
            </tr>
            <?php
            echo $this->params_form;
            ?>
            <tr>
                <td></td>
                <td>
                    <button type="submit" name="_csrf" value="<?php echo $this->_csrf; ?>" class="btn btn-success">Редактировать шаблон</button>
                </td>
            </tr>
        </table>
    </form>

</div>
