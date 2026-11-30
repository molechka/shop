<div class="row notify">

</div> 
<form class="formsend" action="#" data-action="/forms/send/<?php echo $this->form["id"]; ?>" method='POST'>
    <div class="form-group">
        <label>Вбейте правильный Email адрес и норм</label>
        {%email_input%}
    </div><!-- //.form-group -->
    <button name="_csrf" value="<?php echo $this->_csrf; ?>" type="submit">ГОТОВО</button>
</form>
