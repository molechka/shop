$(".formsend").submit(function(){
 var iframe;
var $form=$(this);
$form.attr("action",$form.data("action"));
var tmp=$(this).data("notify");
var notify=".notify";
if(tmp){
    notify=tmp;
}
    if (!$form.attr('target'))
    {
        //create a unique iframe for the form
        iframe = $("<iframe></iframe>").attr('name', 'ajax_form_' + Math.floor(Math.random() * 999999)).hide().appendTo($('body'));
       $form.attr('target', iframe.attr('name'));
 
    }
  

   
        iframe = iframe || $('iframe[name=" ' + $form.attr('target') + ' "]');
        iframe.on("load",function ()
        {
            //get the server response
            var response = iframe.contents().find('body').text();
            var obj=JSON.parse(response);
                    
                    if(obj.type=="success"){
                    $(notify).html("<div class='alert alert-success'><p>"+obj.message+"</p></div>")  
                      $form.trigger( 'reset' );
                    }else {
                   $(notify).html("<div class='alert alert-danger'><p>"+obj.message+"</p></div>")    
    
                    }
                    $(notify).show(); 
        });
        
       
});
$(document).ready(function(){
  $(".change_main_img").on("click",function(){
     var image=$(this).attr("src");
     $(".main_img").attr("src",image);
     return false;
  });
  $(".choose_phone").on("click choose",function(){
         var phone = $(this).find(':selected').data('phone');

    if(phone ){
    $("#InputPhone").val(phone);
 
}
      return true;
  });
   $(".enablecolors").on("click",function(){
     $(".colors").prop("checked",true);
     return false;
  });
   $(".disablecolors").on("click",function(){
     $(".colors").prop("checked",false);
     return false;
  });
  
  $(".enablesize").on("click",function(){
     $(".sizes").prop("checked",true);
     return false;
  });
   $(".disablesize").on("click",function(){
     $(".sizes").prop("checked",false);
     return false;
  });
  $(".choose_addr").on("click choose",function(){
         var addr = $(this).find(':selected').data('addr');

    if(addr ){
 
    $("#InputAddr").val(addr);
}
      return true;
  });
})
