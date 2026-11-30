<tr>
    <td>api key</td>   
    <td><input type="text" name="params[api_key]" value="<?php
        if (isset($this->params['api_key'])) {
            echo $this->params['api_key'];
        }
        ?>" class="form-control"></td>
</tr>
<tr>
    <td>bot username</td>   
    <td><input type="text" name="params[username]" value="<?php
        if (isset($this->params['username'])) {
            echo $this->params['username'];
        }
        ?>" class="form-control"></td>
</tr>
<tr>
    <td>Введите @логины каналов разделенные запятой куда надо постить</td>   
    <td><input type="text" name="params[channel]" value="<?php
        if (isset($this->params['channel'])) {
            echo $this->params['channel'];
        }
        ?>" class="form-control"></td>
</tr>
<?php
if (isset($this->params['channel']) and isset($this->params['username']) and isset($this->params['api_key'])) {
    ?>
    <tr>
        <td>шаг 1.</td>
        <td><a href="/share/telegram/hook/<?php echo $this->key; ?>" target="_blank">Для активации бота перейдите по ссылке </a></td>
    </tr>

    <?php
}
?>



