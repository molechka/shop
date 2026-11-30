<select class="form-control" name="<?php echo $this->name; ?>">
    <?php
    if (count($this->rows)) {
        foreach ($this->rows as $row) {
            $selected = "";

            if (isset($this->value['last_id']) and (int) $this->value['last_id'] == (int) $row['value']) {
                $selected = "selected";
            }
            ?>
            <option <?php echo $selected; ?> value="<?php echo $row['value'] ?>"><?php echo $row['title']; ?></option>
            <?php
        }
    }
    ?>
</select>
