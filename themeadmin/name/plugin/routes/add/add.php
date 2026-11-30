<ol class="breadcrumb">
    <li><a href="{pathadmin}routes/index">SEO</a></li>
    <li class="active">Добавление ссылки</li>
</ol>
<div class="block">
    <!-- Example Title -->
    <div class="block-title">
        <div class="block-options pull-right">
            <div class="btn-group">
                <ol class="breadcrumb">
                    <li><a href="{pathadmin}index"><i class="fa fa-home"></i></a></li>
                    <li><a href="{pathadmin}routes/list/index">SEO</a></li>
                    <li><a href="{pathadmin}routes/add/index">Добавление ссылки</a></li>
                </ol>

            </div>
        </div>
        <h2>Добавление ссылки</h2>
    </div>
    <!-- END Example Title -->
    <div class="row well">
        <p>Для роутинга используется https://github.com/klein/klein.php</p>
        <p>[id] числовые значения от 0 до 9</p>
        <p>{id} текст </p>
    </div>

    <!-- Example Content -->
    <form enctype="multipart/form-data" action='{pathadmin}routes/add/doadd' method="POST">
        <table class="table">
            <tbody>
                <tr>
                    <td>старая ссылка </td>
                    <td><input type="text" name="old_link" class="form-control"  required value="">
                    </td>
                </tr>
                <tr>
                    <td>новая  ссылка </td>
                    <td><input type="text" name="new_link" class="form-control"  required value="">
                    </td>
                </tr>

                <tr>
                    <td>meta title </td>
                    <td><input type="text" name="meta_title" class="form-control"  required value="">
                    </td>
                </tr>

                <tr>
                    <td>meta description </td>
                    <td><textarea class="form-control " required name="meta_description" name="content" rows=10>

                        </textarea>
                    </td>
                </tr>
                <tr>
                    <td>meta keywords </td>
                    <td><textarea class="form-control " required name="meta_keywords" name="content" rows=10>

                        </textarea>
                    </td>
                </tr>






                <tr>
                    <td></td>
                    <td><button type="submit" class="btn btn-warning"><i class="fa fa-floppy-o"></i> Добавить ссылку</button></td>

                </tr>

            </tbody>
        </table>
        <input type="hidden" name="_csrf" value="<?php echo $this->_csrf; ?>">

    </form>

</div>
