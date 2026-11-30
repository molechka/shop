<ol class="breadcrumb">
    <li><a href="{pathadmin}forms/manage/<?php echo $this->form['id']; ?>"><?php echo $this->form['title']; ?></a></li>

    <li class="active">Просмотр сообщения #<?php echo $this->row['last_id']; ?></li>
</ol>
<div class="block">
    <!-- Example Title -->
    <div class="block-title">
        <div class="block-options pull-right">

        </div>
        <h2>Сообщение #<?php echo $this->row['last_id']; ?></h2>
    </div>
    <!-- END Example Title -->

    <!-- Example Content -->
    <table class="table">
        <tr>
            <td>Дата создания</td>
            <td><?php echo $this->row['date_create']; ?></td>
        </tr>
        <?php
        if (count($this->form['fields'])) {
            foreach ($this->form['fields'] as $name => $field) {
                ?>
                <tr>
                    <td><?php echo $field['title']; ?></td>
                    <td><?php echo $this->row[$name . "_val"]; ?></td>
                </tr>
                <?php
            }
        }
        ?>
    </table>

</div>
