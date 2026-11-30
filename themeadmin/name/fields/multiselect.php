<select class="form-control" name="<?php echo $this->name; ?>[]" multiple="multiple">
    <?php
    if (count($this->rows)) {
        foreach ($this->rows as $row) {
            $selected = "";

            if (isset($this->values['id_' . $row['value']])) {
                $selected = "selected";
            }
            ?>
            <option <?php echo $selected; ?> value="<?php echo $row['value'] ?>"><?php echo $row['title']; ?></option>
            <?php
        }
    }
    ?>
</select>
