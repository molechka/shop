<div class="block">
                           <!-- Example Title -->
                           <div class="block-title">
                               <div class="block-options pull-right">
                                    <div class="btn-group">


                                   </div>
                               </div>
                               <h2>Список пользователей</h2>
                           </div>
                           <!-- END Example Title -->

                           <!-- Example Content -->
                          <table class="table">
                          <thead>
                          <tr>
                          <th>ID</th>
                          <th>Email</th>
                          <th>Имя</th>
                          </tr>
                          </thead>
                          <tbody>
                          <?php
                         
if(count($this->rows)){
foreach($this->rows as $row){
?>
<tr>
<td><?=$row['id'];?></td>
<td><?=$row['email'];?></td>
<td><?=$row['name'];?></td>
</tr>
<?php
}
}
                          ?>
                          </tbody>
                          </table>
                          <?php echo $this->pages;?>
                       </div>
