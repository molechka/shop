<tr>
    <td>consumerkey</td>   
    <td><input type="text" name="params[consumerkey]" value="<?php
        if (isset($this->params['consumerkey'])) {
            echo $this->params['consumerkey'];
        }
        ?>" class="form-control"></td>
</tr>
<tr>
    <td>consumersecret</td>   
    <td><input type="text" name="params[consumersecret]" value="<?php
        if (isset($this->params['consumersecret'])) {
            echo $this->params['consumersecret'];
        }
        ?>" class="form-control"></td>
</tr>
<tr>
    <td>accessToken</td>   
    <td><input type="text" name="params[token]" value="<?php
        if (isset($this->params['token'])) {
            echo $this->params['token'];
        }
        ?>" class="form-control"></td>
</tr>
<tr>
    <td>accessTokenSecret</td>   
    <td><input type="text" name="params[tokensecret]" value="<?php
        if (isset($this->params['tokensecret'])) {
            echo $this->params['tokensecret'];
        }
        ?>" class="form-control"></td>
</tr>
