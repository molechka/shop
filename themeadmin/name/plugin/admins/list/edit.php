<div class="block">
                           <!-- Example Title -->
                           <div class="block-title">
                               <div class="block-options pull-right">
                                    <div class="btn-group">
                                      <ol class="breadcrumb">
                                                                                  <li><a href="{pathadmin}index"><i class="fa fa-home"></i></a></li>
                                                                                  <li><a href="{pathadmin}admins/list/index">Администраторы</a></li>
                                                                                  <li><a href="#">Редактирование</a></li>
                                                                              </ol>

                                   </div>
                               </div>
                               <h2>Управление администраторами</h2>
                               <form action="{pathadmin}admins/list/doedit/<?php echo $this->key_admin;?>" method="POST">
                                 <table class="table">
                               <tr>
                                 <td>Логин</td>
                                 <td><input type="text" value="<?php echo $this->admin['login'];?>" name="login" required  class="form-control" required></td>
                               </tr>
                               <tr>
                                 <td>Пароль </td>
                                 <td><input type="text" value="" name="password"     class="form-control" ></td>
                               </tr>

                               <?php
                                if (count($this->access)) {
                                    foreach ($this->access as $acc) {
                                        $checked="";
                                        if (in_array($acc['name'], $this->admin['access'])) {
                                            $checked="checked";
                                        } ?>
                                        <tr>
                                          <td><?php echo $acc['title']; ?></td>
                                          <td><input <?php echo $checked; ?> type="checkbox" name="access[]" value="<?php echo $acc['name']; ?>"></td>
                                        </tr>
                                        <?php

                                    }
                                }
                               ?>
                               <tr>
                                 <td><button type="submit" class="btn btn-primary">Редактировать</button></td>
                                 <input type="hidden" name="_csrf" value="<?php echo $this->_csrf;?>">
                               </tr>
                                 </table>
                               </form>
                           </div>
                           <!-- END Example Title -->

                           <!-- Example Content -->


                       </div>
