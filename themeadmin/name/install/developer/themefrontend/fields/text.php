<textarea <?php
if ($this->required == 1) {
    echo 'required';
}
?> class="form-control" placeholder="<?php echo $this->placeholder; ?>" name="<?php echo $this->name; ?>"></textarea>