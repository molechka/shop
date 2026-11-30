<tr>
    <td>appkey</td>   
    <td><input type="text" name="params[appkey]" value="<?php
        if (isset($this->params['apikey'])) {
            echo $this->params['apikey'];
        }
        ?>" class="form-control"></td>
</tr>
<tr>
    <td>appsecret</td>   
    <td><input type="text" name="params[appsecret]" value="<?php
        if (isset($this->params['appsecret'])) {
            echo $this->params['appsecret'];
        }
        ?>" class="form-control"></td>
</tr>
<?php
if (isset($this->params['appkey']) and isset($this->params['appsecret'])) {
    ?>
    <tr>
        <td></td>
        <td><a href="<?php echo share\templates\instagramShareModel::getLink($this->row, $this->key); ?>">Авторизоваться в instagram</a> </td>
    </tr>
    <?php
}
?>
