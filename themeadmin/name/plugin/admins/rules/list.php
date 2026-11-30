<div class="block">
                           <!-- Example Title -->
                           <div class="block-title">
                               <div class="block-options pull-right">
                                    <div class="btn-group">


                                   </div>
                               </div>
                               <h2>Права доступа</h2>
                               <form action="{pathadmin}admins/rules/add" method="POST">
                                 <table class="table">
                               <tr>
                                 <td>Заголовок</td>
                                 <td><input type="text" name="title" required  class="form-control" required></td>
                               </tr>
                               <tr>
                                 <td>Имя </td>
                                 <td><input type="text" name="name" required   class="form-control" required></td>
                               </tr>
                               <tr>
                                 <td><button type="submit" class="btn btn-primary">Добавить</button></td>
                                 <input type="hidden" name="_csrf" value="<?php echo $this->_csrf;?>">
                               </tr>
                                 </table>
                               </form>
                           </div>
                           <!-- END Example Title -->

                           <!-- Example Content -->
                          <table class="table">
                          <thead>
                          <tr>

                          <th>Название</th>
                          <th>Имя</th>

                          <th></th>


                          </tr>
                          </thead>
                          <tbody>
                          <?php

if (count($this->rows)) {
    foreach ($this->rows as $key=>$row) {
        ?>
<tr>
<td><?php echo $row['title']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><a class="btn btn-primary" href="{pathadmin}admins/rules/delete/<?=$key; ?>"><i class="fa fa-remove"></i></a></td>

 </tr>
<?php

    }
}
                          ?>
                          </tbody>
                          </table>

                       </div>
