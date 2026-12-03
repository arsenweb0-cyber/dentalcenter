jQuery(document).ready(function($) {

	var device = (/android|webos|iphone|ipad|ipod|blackberry|iemobile|opera mini/i.test(navigator.userAgent.toLowerCase()));
	var navInfo = window.navigator.appVersion.toLowerCase();
	var so = 'Sistema Operativo';
		if(navInfo.indexOf('win') != -1){
			so = 'Windows';
			$("html").niceScroll({
				cursorwidth:"10px",
			});
		}else if(navInfo.indexOf('linux') != -1){
			so = 'Linux';
		}else if(navInfo.indexOf('mac') != -1){
			so = 'Macintosh';
		}


	$(window).scroll(function(){
        if ($(this).scrollTop() > 200) {
            $('.fix-top').fadeIn();
        } else {
            $('.fix-top').fadeOut();
        }
    });
    $('#ir-top').click(function(event) {
        /* Act on the event */
        console.log("arriba");
        $('html, body').animate({
            scrollTop: $("body").offset().top
        }, 500);
    });

    

    /* NAVEGAR XD */
	$('.navegar').click(function(event) {
		/* Act on the event */
		event.preventDefault();
		var nav = $(this).attr('data-index');
		// console.log(nav);
		if($('header').hasClass('mostrar-menu')){
			$('header').removeClass('mostrar-menu');
		}
		$('html, body').animate({
            scrollTop: $('#'+nav).offset().top
        }, 500);
	});

	$('#mostrar-menu').click(function(event) {
		/* Act on the event */
		event.preventDefault();
		$('header').toggleClass('mostrar-menu');
	});

	//CHAT BOT WHATSAPP
	$('.display_whatsapp').click(function(event){
		event.preventDefault();

		$('.whatsapp_widget').removeClass('minimized');
		$('.whatsapp_widget').addClass('displayed');
	});

	$('.action_whats').click(function(event){
		event.preventDefault();
		var action = $(this).attr('data-rel');

		if(action == 'minimized') {
			$('.whatsapp_widget').removeClass('displayed');
			$('.whatsapp_widget').addClass('minimized');
			$('#whatsapp_widget_minimized').show();
		}

		if(action == 'close') {
			$('.whatsapp_widget').removeClass('displayed');
			$('#whatsapp_widget_minimized').hide();
		}
	});

	$('#whatsapp_widget_minimized').click(function(event){
		event.preventDefault();

		$('.whatsapp_widget').removeClass('minimized');
		$('#whatsapp_widget_minimized').hide();
		$('.whatsapp_widget').addClass('displayed');
	});
});