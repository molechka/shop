<select class="form-control" name="<?php echo $this->name; ?>">

    <?php
    if (count($this->rows)) {
        foreach ($this->rows as $row) {
            $selected = "";

            if ((int) $this->value == (int) $row['value']) {
                $selected = "selected";
            }
            ?>
            <option <?php echo $selected; ?> value="<?php echo $row['value'] ?>"><?php echo $row['title']; ?></option>
            <?php
        }
    }
    ?>
</select>
