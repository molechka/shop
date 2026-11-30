<select class="form-control" name="<?php echo $this->name; ?>">
    <option <?php if ($this->value == "percent") {
    echo 'selected';
} ?> value="percent">Процент</option>
    <option <?php if ($this->value == "number") {
    echo 'selected';
} ?> value="number">Число</option>
</select>
