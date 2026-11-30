<div class="row notify"></div>
<form action="#" class="zoomIn wow formsend contactform"   data-action="/forms/send/<?php echo $this->form["id"]; ?>" data-formid="<?php echo $this->form["id"]; ?>" method="POST" enctype="multipart/form-data" data-wow-delay="1s">
    <div class="form-group">
        <input type="email"  name="email" class="form-control" placeholder="Email Адрес" required>
        <button type="submit" name="_csrf" value="<?php echo $this->_csrf; ?>">Подписаться</button>
    </div><!-- //.form-group -->
</form>


