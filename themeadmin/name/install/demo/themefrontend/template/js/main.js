function cBrowser() {
	var ua = navigator.userAgent;
	var bName = function () {
		if (ua.search(/Trident\/7.0/) > -1 && ua.search(/NET4.0/) > -1) return "ie11";
		if (ua.search(/MSIE/) > -1) return "ie";
		if (ua.search(/Firefox/) > -1) return "firefox";
		if (ua.search(/Opera/) > -1) return "opera";
		if (ua.search(/Chrome/) > -1) return "chrome";
		if (ua.search(/Safari/) > -1) return "safari";
		if (ua.search(/Konqueror/) > -1) return "konqueror";
		if (ua.search(/Iceweasel/) > -1) return "iceweasel";
		if (ua.search(/SeaMonkey/) > -1) return "seamonkey";}();
	var version = function (bName) {
		switch (bName) {
			case "ie" : return (ua.split("MSIE ")[1]).split(";")[0];break;
			case "ie11" : return "11";break;
			case "firefox" : return ua.split("Firefox/")[1];break;
			case "opera" : return ua.split("Version/")[1];break;
			case "chrome" : return (ua.split("Chrome/")[1]).split(" ")[0];break;
			case "safari" : return (ua.split("Version/")[1]).split(" ")[0];break;
			case "konqueror" : return (ua.split("KHTML/")[1]).split(" ")[0];break;
			case "iceweasel" : return (ua.split("Iceweasel/")[1]).split(" ")[0];break;
			case "seamonkey" : return ua.split("SeaMonkey/")[1];break;
		}}(bName);
	return [bName,bName + version.split(".")[0],bName + version];
}

$(document).ready(function(){
    cbrowser = cBrowser();
    if(cbrowser.indexOf("safari")>=0 && cbrowser.indexOf("4")>=0){
	$("body").addClass('oldsafari');
    }

    $(".slider .slides img").eq(0).addClass('active');
    $(".slider .buttons a").eq(0).addClass('active');
    $(".foto_cats a").eq(0).addClass('active');
    $(".foto_albums").eq(0).addClass('show');
    $(".articles .article").eq(0).addClass('active');

    $(".slider .buttons a").click(function(){
        var index = $(this).index();
        $(".slider .buttons a").removeClass("active");
        $(this).addClass("active");

        img = $(".slider .slides img").eq(index);
        $(".slider .slides img").not(img).fadeOut(500);
        img.fadeIn(500);
        return false;
    });

    setInterval(function(){
        var index = $(".slider .buttons a.active").index();
        var next = index + 1;
        if (next >= $(".slider .buttons a").length) next = 0;

        $(".slider .buttons a").removeClass("active");
        $(".slider .buttons a").eq(next).addClass("active");

        img = $(".slider .slides img").eq(next);
        $(".slider .slides img").not(img).fadeOut(500);
        img.fadeIn(500);

    }, 5000);

    $(".slider .rowleft").click(function(){
        var index = $(".slider .buttons a.active").index();
        var next = index - 1;
        if (next == -1) next = $(".slider .buttons a").length-1;

        $(".slider .buttons a").removeClass("active");
        $(".slider .buttons a").eq(next).addClass("active");

        img = $(".slider .slides img").eq(next);
        $(".slider .slides img").not(img).fadeOut(500);
        img.fadeIn(500);

        return false;
    });

    $(".slider .rowright").click(function(){
        var index = $(".slider .buttons a.active").index();
        var next = index + 1;
        if (next >= $(".slider .buttons a").length) next = 0;

        $(".slider .buttons a").removeClass("active");
        $(".slider .buttons a").eq(next).addClass("active");

        img = $(".slider .slides img").eq(next);
        $(".slider .slides img").not(img).fadeOut(500);
        img.fadeIn(500);

        return false;
    });



    /* hod stroitelstva */
    $("section.hod  .small .objs a").click(function(){
        ind = $(this).index();
        $("section.hod  .small .objs a").removeClass("active");
        $("section.hod  .small .objs a").eq(ind).addClass("active");
        $("section.hod .forvideo .vid").hide();
        $("section.hod .forvideo .vid").eq(ind).show();
        return false;
    });

    $("section.hod  .small .row1").click(function(){
        ind = $("section.hod  .small .objs a.active").index();
        ind -= 1;
        if (ind<0)ind=2;
        $("section.hod  .small .objs a").removeClass("active");
        $("section.hod  .small .objs a").eq(ind).addClass("active");
        $("section.hod .forvideo .vid").hide();
        $("section.hod .forvideo .vid").eq(ind).show();
        return false;
    });

     $("section.hod  .small .row2").click(function(){
        ind = $("section.hod  .small .objs a.active").index();
        ind += 1;
        if (ind==3)ind=0;
        $("section.hod  .small .objs a").removeClass("active");
        $("section.hod  .small .objs a").eq(ind).addClass("active");
        $("section.hod .forvideo .vid").hide();
        $("section.hod .forvideo .vid").eq(ind).show();
        return false;
    });


    /* contacts */
    if ($(".contacts_img").length && false) {
	$(".contacts_img").attr("id","map");

        var myMap = new ymaps.Map("map", {
            center: [55.76, 37.64],
            zoom: 10
        }),
        myGeoObject = new ymaps.GeoObject({
            geometry: {
                type: "Point",
                coordinates: [55.8, 37.8]
           }
        });
        myMap.geoObjects.add(myGeoObject);
    }

    /* articles */
    $(".articles .article a.closeopen").click(function(){
        $(this).closest(".article").toggleClass("active");
        return false;
    });



    /* ozerniy - stages of constructions */
    allsects = $(".content .scale .imgs>div>a").length;
    adding = 26 - allsects;
    for(i=0;i<adding;i++){
        $(".content .scale .imgs").append("<div></div>");
    }
 
    //preload stages images
    jQuery.preloadImages = function()
    {
	 for(var i = 0; i<arguments.length; i++)
	 {
	  jQuery("<img>").attr("src", arguments[i]);
	 }
    };
    $.preloadImages("assets/templates/rsk/images/ready0.png");
    for(i=1;i<=10;i++){
	$.preloadImages("assets/templates/rsk/images/ready"+String(i)+"0.png");
    }

    $(".content .scale .imgs div img").mouseover(function(){
        $(".content .scale .imgs div").removeClass("over");
        $(this).closest('div').addClass("over");
        dt = $(this).attr("alt");
        pc = $(this).attr("rel");
        $(".ready_percent span").html(pc);
        x = $(this).parent().parent().position().left;
        $(".content .scale .line2 .dtt").css("left",(x+106)+"px");
        $(".content .scale .line2 .dtt").html(dt);
	newpc = Number(pc.replace("%",""));
	for(j=0;j<=10;j++){
		result = newpc%10;
		if (result == 0) break;
		else newpc--;
	}
        $(".content .scale .ready").css("background-image","url('assets/templates/rsk/images/ready"+String(newpc)+".png')");
    });

    $(".content .scale .imgs div img:first").trigger('mouseover');

    $(".fancybox").fancybox();
    $(".TableFlats a").fancybox();

    $(".scrollto").click(function(){
        id = $(this).attr("href");
        t = $(id).offset().top;
        $("html,body").animate({"scroll-top":t+"px"},500);
        return false;
    });

    var l = $(".slider_gal .imgs .wrapper a").length;
    var w = $(".slider_gal .imgs .wrapper a").eq(0).width();
    var one_width = w+6;
    $(".slider_gal .imgs .wrapper").css("width",(l*one_width)+"px");

    $(".slider_gal .row1").click(function(){
        $(".slider_gal .imgs").scrollLeft(one_width);
        $(".slider_gal .imgs .wrapper a:last").insertBefore(".slider_gal .imgs .wrapper a:first");
        $(".slider_gal .imgs").animate({scrollLeft:0},400);
        return false;
    });

    $(".slider_gal .row2").click(function(){
        $(".slider_gal .imgs").animate({scrollLeft:one_width},{duration:400,complete:function(){
            $(".slider_gal .imgs .wrapper a:first").insertBefore(".slider_gal .imgs .wrapper a:last");
            $(".slider_gal .imgs").scrollLeft(0);
        }});
        return false;
    });


    /* fotootchet */
    $(".foto_cats a").click(function(){
        $(".foto_cats a").removeClass("active");
        $(this).addClass("active");
        var ind = $(this).index();
        $(".foto_albums").hide();
        $(".foto_albums").eq(ind).show();
        return false;
    });

    $(".foto_albums .row1").click(function(){
	var scroll_now = $(this).parent().find(".albums").scrollTop();
	scroll_now -= 139;
	if(scroll_now<0)scroll_now=0;
	$(this).parent().find(".albums").animate({scrollTop:scroll_now+"px"},{duration:300, queue:false});
        return false;
    });

    $(".foto_albums .row2").click(function(){
        var scroll_now = $(this).parent().find(".albums").scrollTop();
	scroll_now += 139;
	$(this).parent().find(".albums").animate({scrollTop:scroll_now+"px"},{duration:300, queue:false});
        return false;
    });

	$("menu>li>a").click(function(){
		level2 = $(this).parent().find("ul").length;
		if(level2)return false;
	});

	$(".ozeromap area.fancybox").hover(function(){
		ind = $(this).index();
		if(ind==16)num="1";
		if(ind==15)num="2";
		if(ind==14)num="3";
		if(ind==13)num="4";
		if(ind==12)num="5";
		$(this).closest(".genplan_map").find('img:first').attr('src','/files/tmpfiles/genplan/oz_genplan'+num+'.jpg');
	},function(){
		$(this).closest(".genplan_map").find('img:first').attr('src','/files/tmpfiles/genplan/oz_genplan.jpg');
	});
	


});