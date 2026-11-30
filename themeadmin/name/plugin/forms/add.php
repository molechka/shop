<div class="block">
    <!-- Example Title -->
    <div class="block-title">
        <div class="block-options pull-right">

        </div>
        <h2>Добавление формы</h2>
    </div>
    <!-- END Example Title -->

    <!-- Example Content -->
    <form action="{pathadmin}forms/ajaxadd" class="ajaxsend" method="POST">
        <table class="table">
            <tr>
                <td>Тип хранения данных</td>
                <td>
                    <select name="type" class="typecontrol form-control">
                        <?php
                        $params = plugsystem\GlobalParams::params();
                        $onlymongodb = true;

                        if (!(isset($params['ismongodb']) and $params['ismongodb'] == true)) {
                            $onlymongodb = false;
                            ?>
                            <option data-fields="content/tables/select/"  data-link="content/tables/field/" value="mysql">mysql</option>
                            <?php
                        }
                        if ($this->ismongodb) {
                            ?>
                            <option data-fields="mg/collections/select/"  data-link="mg/collections/field/" value="mongodb">mongodb</option> 

                            <?php
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Название формы</td>
                <td><input type="text" name="title" class="form-control" required></td>
            </tr>
            <tr>
                <td>Email для уведомлений</td>
                <td><input type="email" name="email" class="form-control" required></td>
            </tr>

            <tr>
                <td colspan="2"><strong>Поля в форме</strong>:</td>
            </tr>
            <tr class="tr_add_field">
                <td class="fields_list">
                    <select class="form-control table_field" name="field" >
                        <?php
                        if (count($this->fields)) {
                            foreach ($this->fields as $field) {
                                ?>
                                <option value="<?php echo $field['name']; ?>"><?php echo $field['title']; ?></option>
                                <?php
                            }
                        }
                        ?>
                    </select>
                </td>
                <td>
                    <a href="#" data-link="<?php if (!$onlymongodb) { ?>content/tables/field/<?php } else { ?>mg/collections/field/<?php } ?>" data-next="0" class="btn btn-success addfield"><i class="fa fa-plus"></i> поле</a>
                </td>
            </tr>



            <tr><td></td>
                <td><button class="btn btn-danger btn_add_table" disabled name="_csrf" value="<?php echo $this->_csrf ?>">Создать форму</button></td>
            </tr>
        </table>
    </form>

</div>
