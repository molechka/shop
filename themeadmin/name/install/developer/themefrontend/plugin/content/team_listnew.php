<?php
if (count($this->rows)) {
    foreach ($this->rows as $row) {
        ?><a href="/content/team/<?php echo $row["last_id"]; ?>"><p><?php echo $row["name_val"]; ?></p><p><?php echo $row["fullname_val"]; ?></p><p><?php echo $row["job_val"]; ?></p><p><?php echo $row["specialist_val"]; ?></p><p><?php echo $row["xperience_val"]; ?></p><p><?php echo $row["photo_val"]; ?></p><p><?php echo $row["age_val"]; ?></p><p><?php echo $row["expert_val"]; ?></p><p><?php echo $row["skills_val"]; ?></p><p><?php echo $row["content_val"]; ?></p><p><?php echo $row["about_val"]; ?></p><p><?php echo $row["adress_val"]; ?></p><p><?php echo $row["email1_val"]; ?></p><p><?php echo $row["email2_val"]; ?></p><p><?php echo $row["phone1_val"]; ?></p><p><?php echo $row["phone2_val"]; ?></p></a><?php
    }
} echo $this->pages;
