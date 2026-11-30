<ol class="breadcrumb">

    <li><a href="{pathadmin}share/index">Авто-sharing шаблоны</a></li>
    <li class="active">Новый шаблон</li>
</ol>

<div class="block">
    <!-- Example Title -->
    <div class="block-title">
        <div class="block-options pull-right">
            <div class="btn-group">


            </div>
        </div>
        <h2>Новый шаблон</h2>
    </div>
    <!-- END Example Title -->

    <form action="{pathadmin}share/doadd" method="POST">
        <table class="table">
            <tr>
                <td>
                    Название шаблона    
                </td>
                <td><input type="text" name="title" class="form-control"></td>
            </tr>
            <tr>
                <td>Тип публикации</td>
                <td>
                    <select name="type_publish" class="form-control">
                        <option value="link">Только ссылка</option> 
                        <option value="textlink">Текст и ссылка</option>
                        <option value="text">Только текст</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Перечислите через запятую поля в которых хранится изображения</td>   
                <td><textarea name="photos_field" class="form-control"></textarea></td>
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
                <td><textarea name="text_field" class="form-control"></textarea></td>
            </tr>
            <tr>
                <td>Тип шаблона</td>
                <td>
                    <select class="form-control" name="type">
                        <?php
                        if (count($this->types)) {
                            foreach ($this->types as $type) {
                                ?>
                                <option value="<?php echo $type; ?>"><?php echo $type; ?></option>
                                <?php
                            }
                        }
                        ?>
                    </select>
                </td>
            </tr>

            <tr>
                <td></td>
                <td>
                    <button type="submit" name="_csrf" value="<?php echo $this->_csrf; ?>" class="btn btn-success">Добавить шаблон</button>
                </td>
            </tr>
        </table>
    </form>

</div>
