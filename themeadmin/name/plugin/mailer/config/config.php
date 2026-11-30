<div class="block">
                           <!-- Example Title -->
                           <div class="block-title">
                               <div class="block-options pull-right">
                                    <div class="btn-group">


                                   </div>
                               </div>
                               <h2>Отправка почты</h2>

                           </div>
                           <!-- END Example Title -->

                         <form action="{pathadmin}mailer/config/save" method="POST">
                          <table class="table">
                            <tr>
                              <td>Тип отправки</td>
                              <td>
                              <select class="form-control" name="type" required>
                              <option <?php if (isset($this->config['type']) and $this->config['type']=="sendmail") {
    echo 'selected';
} ?> value="sendmail">sendmail</option>
                              <option  <?php if (isset($this->config['type']) and $this->config['type']=="smtp") {
    echo 'selected';
} ?>  value="smtp">smtp</option>
                              </select></td>
                            </tr>
                          <tr>
                            <td>Хост</td>
                            <td>
                              <input type="text" class="form-control" value="<?php if (isset($this->config['host'])) {
    echo $this->config['host'];
} ?>" name="host" required>
                            </td>
                          </tr>
                          <tr>
                            <td>Шифрование</td>
                            <td>
                            <select class="form-control" required name="encryption">
                              <option value="none">Без шифрования</option>
                              <option <?php if (isset($this->config['encryption']) and $this->config['encryption']=="ssl") {
    echo 'selected';
} ?> value="ssl">ssl</option>
<option <?php if (isset($this->config['encryption']) and $this->config['encryption']=="tls") {
    echo 'selected';
} ?> value="tls">tls</option>
                            </select></td>
                          </tr>
                          <tr>
                            <td>Порт</td>
                            <td><input type="number" name="port" class="form-control"  value="<?php if (isset($this->config['port'])) {
    echo $this->config['port'];
} ?>" required></td>
                          </tr>
                          <tr>
                            <td>Email</td>
                            <td><input type="email" name='email' class="form-control" value="<?php if (isset($this->config['email'])) {
    echo $this->config['email'];
} ?>" required></td>
                          </tr>
                          <tr>
                            <td>Пароль</td>
                            <td><input type="text" name='password' value="<?php if (isset($this->config['password'])) {
    echo $this->config['password'];
} ?>" class="form-control" required></td>
                          </tr>
                          <tr>
                            <td>Механизм отправки</td>
                            <td>
                               <select name="run_type" class="form-control" required>
                                  <option <?php if (isset($this->config['run_type']) and $this->config['run_type']=="standart") {
    echo 'selected';
} ?> value="standart">По стандарту</option>
                                  <option <?php if (isset($this->config['run_type']) and $this->config['run_type']=="cron") {
    echo 'selected';
} ?> value="cron">В фоне</option>
                               </select>
                            </td>
                          </tr>
                       <tr>
                         <td>
                           <input type="hidden" name="_csrf" value="<?php echo $this->_csrf;?>">

                         </td>
                         <td>
                           <button type="submit" class="btn btn-submit">Сохранить</button>
                         </td>
                       </tr>
                          </table>
                         </form>

                       </div>
