<input name="<?php echo $this->name; ?>" type="text" class="form-control <?php echo $this->css_class; ?>" placeholder="<?php echo $this->placeholder; ?>" value="<?php echo $this->value ?>" <?php
       if ($this->required == 1) {
           echo 'required';
       }
       ?>>
