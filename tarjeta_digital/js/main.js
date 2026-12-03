jQuery(document).ready(function($) {
  var navInfo = window.navigator.appVersion.toLowerCase();
  var so = 'Sistema Operativo';

  if(navInfo.indexOf('win') != -1) {
    so = 'Windows';
  } else if(navInfo.indexOf('linux') != -1) {
    so = 'Linux';
  } else if(navInfo.indexOf('mac') != -1) {
    so = 'Macintosh';
  }

  $(window).scroll(function() {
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

  var device = (/android|webos|iphone|ipad|ipod|blackberry|iemobile|opera mini/i.test(navigator.userAgent.toLowerCase()));

  /* NAVEGAR XD */
  $('.navegar').click(function(event) {
    /* Act on the event */
    event.preventDefault();
    var nav = $(this).attr('data-index');
    //Scroll event
    $('html, body').animate({
      scrollTop: $('#'+nav).offset().top
    }, 500);

    //MENU
    if($(window).width() < 1025) {
      // === artclose event ===
      $('.artclose').animate({
        padding: '18 37 32 7'
      });

      // === menu event ===
      $('header').animate({
        height: '63'
      },240);

      $('header').removeClass('header--opened');

      $('.social--header').hide();

      $('.logo--header').removeClass('active');

      $('.row--header').animate({
          height: "auto"
      },500);

      // === nav event ===
      $('nav').hide();

      $('.artclose').removeClass('artclose--opened');
      $('.burgx').stop().transition({rotate: "-180", "margin-top": "2px"});
      $('.burgx2').stop().transition({rotate: "180", "margin-top": "17px"});
      $('.burgx3').animate({width: '21'});
    }
  });
});

// MENU
$(document).ready(main);

function main () {
  // BURGX EVENT
  $('.artclose').click(function(event) {

    $('.artclose').toggleClass('artclose--opened');
    var active = $('.artclose').hasClass('artclose--opened');

    if(active) {
      $('.burgx').stop().transition({rotate: "-45", "margin-top": "9px"});
      $('.burgx2').stop().transition({rotate: "45", "margin-top": "9px"});
      $('.burgx3').animate({width: '0'});
    } else {
      $('.burgx').stop().transition({rotate: "-180", "margin-top": "2px"});
      $('.burgx2').stop().transition({rotate: "180", "margin-top": "17px"});
      $('.burgx3').animate({width: '21'});
    }
  });

  // MENU EVENT
  $('.artclose').click(function() {

    $('header').toggleClass('header--opened');
    var active = $('header').hasClass('header--opened');
    var nav_height = $('nav').height();
    var window_height = $(window).height();

    if (active) {
      // === artclose event ===
      $('.artclose').animate({
        padding: '21 7 32'
      });

      var social_header = $('.social--header').height();

      var row_header1 = window_height-social_header;

      if(window_height < 500) {
        $('header').animate({
            height: "100%"
        },500);

        $('.logo--header').addClass('limit');
        $('.social--header').addClass('limit');

        var row_header2 = row_header1-63;

        var row_header = row_header2;

        $('.row--header').animate({
          height: row_header
        },500);
      } else {
        $('header').css('height', 'auto');
        $('.row--header').css('height', 'auto');        
      }

      $('.logo--header').toggleClass('active');
      $('nav').show();

      $('.social--header').show();
    } else {
      // === artclose event ===
      $('.artclose').animate({
        padding: '18 37 32 7'
      });

      // === menu event ===
      $('nav').hide();

      $('.row--header').css('height', 'auto');

      $('.social--header').hide();

      $('header').animate({
        height: '63'
      },240);

      $('header').removeClass('header--opened');

      $('.logo--header').removeClass('active');
    }
  });
};
