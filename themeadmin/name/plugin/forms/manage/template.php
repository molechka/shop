<div class="block">
    <div class="block-title">
        <div class="block-options pull-right">

        </div>
        <h2><?php echo $this->form['title']; ?></h2>
    </div>

    <ul class="nav nav-tabs">
        <li ><a href="{pathadmin}forms/manage/<?php echo $this->form['id']; ?>"><i class="fa fa-envelope"></i> Сообщения</a></li>
        <li ><a href="{pathadmin}forms/manage/setup/<?php echo $this->form['id']; ?>"><i class="fa fa-cog"></i> Настройки</a></li>
        <li class="active"><a href="{pathadmin}forms/manage/template/<?php echo $this->form['id']; ?>"><i class="fa fa-html"></i> Шаблон</a></li>
        <li ><a href="{pathadmin}forms/manage/templateemail/<?php echo $this->form['id']; ?>"><i class="fa fa-html"></i> Шаблон email письма</a></li>

    </ul>
    <!-- Example Content -->
    <h4>Шаблон формы</h4>
    <div class="row">
        <div class="col-md-4">
            <div class="widget-content themed-background-info text-light">
                <i class="fa fa-fw fa-sticky-note"></i> <strong>Подсказки</strong>
            </div> 
            <?php
            if (count($this->form['fields'])) {
                if ($this->form['type'] == "mysql") {
                    foreach ($this->form['fields'] as $key => $field) {
                        $var = '{%' . $key . '_input%}';
                        $html = '<input type="text" name="' . $key . '" >';
                        $html = htmlspecialchars($html);
                        ?>
                        <div class="block" >
                            <div class="block-title">
                                <h2 style="text-transform: lowercase;"><?php echo $var; ?></h2>
                            </div>
                            <p>поле <?php echo $field['title']; ?> </p>
                            <p>тип \content\fields\<?php echo $field['type']; ?></p>
                            <p>путь до шаблона:</p>
                            <p style="word-wrap:break-word;"><?php echo $this->path_fields; ?><?php echo strtolower($field['type']); ?>.php </p>
                            <blockquote><?php echo $html; ?></blockquote>
                        </div>
                        <?php
                    }
                } else {
                    foreach ($this->form['fields'] as $key => $field) {
                        $var = '{%' . $key . '_input%}';
                        ?>
                        <div class="block" >
                            <div class="block-title">
                                <h2 style="text-transform: lowercase;"><?php echo $var; ?></h2>
                            </div>
                            <p>поле <?php echo $field['title']; ?> </p>
                            <p>тип \mg\fields\<?php echo $field['type']; ?></p>
                            <p>путь до шаблона:</p>
                            <p style="word-wrap:break-word;"><?php echo $this->path_fields; ?><?php echo strtolower($field['type']); ?>.php </p>
                        </div>
                        <?php
                    }
                }
            }
            ?>



        </div>
        <div class="col-md-8">
            <div class="row">
                <div class="widget-content themed-background text-light-op">
                    <i class="fa fa-fw fa-pencil"></i> <strong><?php echo $this->path_template; ?></strong>
                </div> 
                <textarea class="form-control" rows="20" readonly="readonly"><?php echo $this->template2; ?></textarea>
            </div>
            <div class="row">или</div>
            <div class="row">
                <div class="widget-content themed-background text-light-op">
                    <i class="fa fa-fw fa-pencil"></i> <strong><?php echo $this->path_template; ?></strong>
                </div> 
                <textarea class="form-control" rows="20" readonly="readonly"><?php echo $this->template; ?></textarea>
            </div>

            <div class="row">
                <div class="widget-content themed-background text-light-op">
                    <i class="fa fa-fw fa-pencil"></i> <strong>JS файл</strong>
                </div> 
                <textarea class="form-control" rows="20" readonly="readonly">$(&quot;.formsend&quot;).submit(function(){
 var iframe;
var $form=$(&quot;.formsend&quot;);
$form.attr(&quot;action&quot;,$form.data(&quot;action&quot;));
    if (!$form.attr('target'))
    {
        //create a unique iframe for the form
        iframe = $(&quot;&lt;iframe&gt;&lt;/iframe&gt;&quot;).attr('name', 'ajax_form_' + Math.floor(Math.random() * 999999)).hide().appendTo($('body'));
       $form.attr('target', iframe.attr('name'));
 
    }
  

   
        iframe = iframe || $('iframe[name=&quot; ' + $form.attr('target') + ' &quot;]');
        iframe.load(function ()
        {
            //get the server response
            var response = iframe.contents().find('body').text();
            var obj=JSON.parse(response);
                    
                    if(obj.type==&quot;success&quot;){
                    $(&quot;.notify&quot;).html(&quot;&lt;div class='alert alert-success'&gt;&lt;p&gt;&quot;+obj.message+&quot;&lt;/p&gt;&lt;/div&gt;&quot;)  
                      $form.trigger( 'reset' );
                    }else {
                   $(&quot;.notify&quot;).html(&quot;&lt;div class='alert alert-danger'&gt;&lt;p&gt;&quot;+obj.message+&quot;&lt;/p&gt;&lt;/div&gt;&quot;)    
    
                    }
                    $(&quot;.notify&quot;).show(); 
        });
        
       
})</textarea>
            </div>

        </div>

    </div>


</div>
