jQuery("document").ready(function($){
    
    var nav = $('.topo-nav');
	    
    if ($(document).height() > 1000){
	
    $(window).scroll(function () {
		if ($(this).scrollTop() > 100) {
            nav.addClass("f-nav");
        } else {
            nav.removeClass("f-nav");
        }
    });
	}
 
});