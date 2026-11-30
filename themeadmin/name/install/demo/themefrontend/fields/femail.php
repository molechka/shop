<input name="<?php echo $this->name; ?>" type="email" class="form-control" placeholder="<?php echo $this->placeholder; ?>" value="<?php echo $this->value ?>" <?php
       if ($this->required == 1) {
           echo 'required';
       }
       ?>>
