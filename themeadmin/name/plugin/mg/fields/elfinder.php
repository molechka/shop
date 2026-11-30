
<a href="#" data-name="<?php echo $this->name;?>" class="choose_file btn btn-success">Выбрать файл</a>
<input class="choose_value_<?php echo $this->name; ?>" type="hidden" name="<?php echo $this->name;?>" value="<?=$this->value?>">
<?php
if (isset($this->option['result'])) {
    ?>
<a target="_blank" href="<?php echo $this->option['result']['url']; ?>" class="namefile choose_file_<?php echo $this->name; ?> btn btn-warning"><?php echo $this->option['result']['namefile']; ?></a>
<?php
 
} else {
    ?>
  <a style="display:none;" target="_blank" href="#" class="namefile choose_file_<?php echo $this->name; ?> btn btn-warning"></a>
<?php

}
?>
