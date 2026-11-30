<div class="block">
    <!-- Example Title -->
    <div class="block-title">
        <div class="block-options pull-right">
            <div class="btn-group">


            </div>
        </div>
        <h2>Добавить меню</h2>

    </div>
    <!-- END Example Title -->

    <form action="{pathadmin}menu/doadd" method="POST">
        <table class="table">
            <tr>
                <td>Название меню</td> 
                <td><input type="text" name="title" class="form-control" required  ></td>
            </tr>
            <tr>
                <td></td> 
                <td><button type="submit" class="btn btn-danger" name="_csrf" value="<?php echo $this->_csrf; ?> ">Добавить меню</button></td>
            </tr>
        </table>
    </form>

</div>
