$(".formsend").submit(function(){
 var iframe;
var $form=$(this);
$form.attr("action",$form.data("action"));
    if (!$form.attr('target'))
    {
        //create a unique iframe for the form
        iframe = $("<iframe></iframe>").attr('name', 'ajax_form_' + Math.floor(Math.random() * 999999)).hide().appendTo($('body'));
       $form.attr('target', iframe.attr('name'));
 
    }
  

   
        iframe = iframe || $('iframe[name=" ' + $form.attr('target') + ' "]');
        iframe.load(function ()
        {
            //get the server response
            var response = iframe.contents().find('body').text();
            var obj=JSON.parse(response);
                    
                    if(obj.type=="success"){
                    $(".notify").html("<div class='alert alert-success'><p>"+obj.message+"</p></div>")  
                      $form.trigger( 'reset' );
                    }else {
                   $(".notify").html("<div class='alert alert-danger'><p>"+obj.message+"</p></div>")    
    
                    }
                    $(".notify").show(); 
        });
        
       
});
$(document).ready(function(){
  $(".tariflink").on("click",function(){
      var tarif=$(this).parents("div").children(".tariff-base").children("h2").text();
      $(".value_tarif").val(tarif);
      $(window).scrollTop($('.contactform').offset().top);
      return false;
  })  
})
