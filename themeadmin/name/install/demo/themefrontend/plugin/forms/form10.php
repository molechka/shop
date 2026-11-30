 
<div class="row notify"></div>
<form action="#" data-action="/forms/send/<?php echo $this->form["id"]; ?>" method='POST' class="form-inline formsend">
    {%phone_input%}
    <button type="submit" name='_csrf' value='<?php echo $this->_csrf; ?>' class="btn-purple">OK</button>
</form>

