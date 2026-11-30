<form action="#" class="formsend contactform" data-action="/forms/send/<?php echo $this->form["id"]; ?>" data-formid="<?php echo $this->form["id"]; ?>" method="POST" enctype="multipart/form-data">
    <div class="row notify"></div>
    <div class="row">
        <div class="form-group col-lg-6 col-md-6 col-sm-12 col-xs-12">
            {%name_input%}

        </div><!-- //.form-group -->
        <div class="form-group col-lg-6 col-md-6 col-sm-12 col-xs-12">
            <input type="number" name="phone" class="form-control" value="" placeholder="Ваш Телефон">


        </div><!-- //.form-group -->
    </div><!-- //.row -->
    <div class="row">
        <div class="form-group col-lg-6 col-md-6 col-sm-12 col-xs-12">
            {%email_input%}
        </div><!-- //.form-group -->
        <div class="form-group col-lg-6 col-md-6 col-sm-12 col-xs-12">
            {%subject_input%}
        </div><!-- //.form-group -->
    </div><!-- //.row -->
    <div class="row">
        <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
            {%message_input%}
        </div><!-- //.form-group -->
    </div><!-- //.row -->
    <input type="hidden" name="tarif" class="value_tarif" value="Не выбран">
    <button type="submit" class='btn-pink' name="_csrf" value="<?php echo $this->_csrf; ?>">отправить</button>
</form>
