<tr>
    <td>client_id</td>   
    <td><input type="text" name="params[client_id]" value="<?php
        if (isset($this->params['client_id'])) {
            echo $this->params['client_id'];
        }
        ?>" class="form-control"></td>
</tr>
<tr>
    <td>secret_key</td>   
    <td><input type="text" name="params[secret_key]" value="<?php
        if (isset($this->params['secret_key'])) {
            echo $this->params['secret_key'];
        }
        ?>" class="form-control"></td>
</tr>
<tr>
    <td>ID группы</td>   
    <td><input type="number" name="params[group_id]" value="<?php
        if (isset($this->params['group_id'])) {
            echo $this->params['group_id'];
        }
        ?>" class="form-control"></td>
</tr>


<?php
if (isset($this->params['group_id']) and isset($this->params['secret_key']) and isset($this->params['client_id'])) {
    $url = 'https://api.vk.com/oauth/authorize?client_id=' . $this->params['client_id'] . '&scope=offline,wall,groups,photos&redirect_uri=https://vk.com&response_type=code';
    ?>
    <tr>
        <td>Как получить токен</td>
        <td></td>
    </tr>
    <tr>
        <td>шаг 1.</td>
        <td>Получите код из адресной строки по ссылке</td>
    </tr>
    <tr>
        <td></td>
        <td><a href="<?php echo $url; ?>" target="_blank"><?php echo $url; ?></a></td>
    </tr>
    <tr>
        <td>шаг 2.</td>
        <td>Замените {code} в ссылке на код полученный из предыдущего шага и перейдите по полученной ссылке</td>
    </tr>
    <tr>
        <td colspan="2">
            <textarea style="width:100%" class="form-control">https://oauth.vk.com/access_token?client_id=<?php echo $this->params['client_id']; ?>&client_secret=<?php echo $this->params['secret_key']; ?>&redirect_uri=https://vk.com&code={code}</textarea>
        </td>
    </tr>
    <tr>
        <td>шаг 3</td>
        <td>полученный access_token скопируйте вставьте в поле вечный токен и сохранитесь</td>
    </tr>

    <tr>
        <td>Вечный токен</td>
        <td><input type="text" name="params[token]" value="<?php
            if (isset($this->params['token'])) {
                echo $this->params['token'];
            }
            ?>" class="form-control"></td>
    </tr>

    <?php
}
?>


