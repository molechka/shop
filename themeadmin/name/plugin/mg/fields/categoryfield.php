<select class="form-control" name="<?php echo $this->name; ?>">
    <option value="main">Это главная категория</option>
    <?php
    if (count($this->rows)) {
        foreach ($this->rows as $row) {

            $selected = "";

            if (is_array($this->value) and isset($this->value['last_id']) and (int) $this->value['last_id'] == (int) $row['value']) {
                $selected = "selected";
            }
            ?>
            <option <?php echo $selected; ?> value="<?php echo $row['value'] ?>"><?php echo $row['title']; ?></option>
            <?php
        }
    }
    ?>
</select>
