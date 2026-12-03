<script type="text/javascript">
    $(window).on('load',function(){
      var comentario = getUrlParameter('comentario');
      var reply = getUrlParameter('respuesta');

      if(comentario != undefined) {
        // console.log(comentario);
        $('html, body').animate({
          scrollTop: $('#COMMENT_'+comentario).offset().top
        }, 500);

        $('#COMMENT_BODY_'+comentario).css('background-color', 'rgba(166,239,184,.9)');

        var delay = 10;
        function countdown() {
          setTimeout(countdown, 1000);
          // console.log("Ends in "  + delay  + " seconds.");
          delay --;

          if(delay == 8) {
            $('#COMMENT_BODY_'+comentario).css('transition', 'all .4s ease-in-out');
            $('#COMMENT_BODY_'+comentario).css('background-color', 'rgba(255, 255, 255, 0)');
          }
        }
        countdown();
      }

      if(reply != undefined) {
        // console.log(reply);
        $('html, body').animate({
          scrollTop: $('#COMMENT_REPLY_'+reply).offset().top
        }, 500);

        $('#COMMENT_BODY_REPLY_'+reply).css('background-color', 'rgba(166,239,184,.9)');

        var delay = 10;
        function countdown() {
          setTimeout(countdown, 1000);
          // console.log("Ends in "  + delay  + " seconds.");
          delay --;

          if(delay == 8) {
            $('#COMMENT_BODY_REPLY_'+reply).css('transition', 'all .4s ease-in-out');
            $('#COMMENT_BODY_REPLY_'+reply).css('background-color', 'rgba(255, 255, 255, 0)');
          }
        }
        countdown();
      }
    });

    function getUrlParameter(sParam) {
      var sPageURL = window.location.search.substring(1),
      sURLVariables = sPageURL.split('&'),
      sParameterName,
      i;
      for (i = 0; i < sURLVariables.length; i++) {
        sParameterName = sURLVariables[i].split('=');

        if (sParameterName[0] === sParam) {
          var value = sParameterName[1].replace(/\+/g, ' ');

          return value === undefined ? true : decodeURIComponent(value);
        }
      }
    };
</script>

<script type="text/javascript">
  $(window).on('load',function() {
    //PAGINACION
    var page_action = $('#page_action').val();
    var meta_key = $('#meta_key').val();

    createPagination(0, page_action, 'blog', meta_key);

    $('#pagination').on('click','a',function(e){
      e.preventDefault();
      var pageNum = $(this).attr('data-ci-pagination-page');

      createPagination(pageNum, page_action, 'blog', meta_key);

      $('html, body').animate({
        scrollTop: $('#POSTS').offset().top
      }, 500);
    });

    function createPagination(pageNum, page_action, blog, meta_key = '') {
      $.ajax({
        url: '<?= base_url(); ?>paginacion/loadData/'+pageNum+'/'+page_action+'/'+blog+'/'+meta_key+'/',
        type: 'get',
        dataType: 'json',
        success: function(responseData){
          $('#pagination').html(responseData.pagination);
          paginationDataPosts(responseData.empData);
        }
      });
    }

    function paginationDataPosts(data, pageNum) {
      $('#list_posts').empty();
      var fechaF = new Date();

      var i = 0;
      for(emp in data) {
        bg_imagen = '<?= base_url(); ?>source/'+ data[emp].url_destacada;
        url = '<?= base_url(); ?>blog/'+data[emp].slug;
        url_categoria = '<?= base_url(); ?>blog/categoria/'+data[emp].categoria_slug;
        var contenido = data[emp].contenido_striped;
        var date = data[emp].pubDate;

        var empRow = '<a href="'+url+'" class="col">';
        empRow += '<div class="thumbnail" style="background-image: url('+bg_imagen+');"><span class="sk_med">'+data[emp].categoria_nombre+'</span></div>';
        empRow += '<div class="txt">';
        empRow += '<p class="ss1 sk_sem">'+data[emp].titulo+'</p>';
        empRow += '<div class="post_info">';
        empRow += '<p class="ss2 lato">'+date+'</p>';
        empRow += '</div>';
        empRow += '</div>';
        empRow += '</a>';

        $('#list_posts').append(empRow);
        i++;
      }
      if(i < 1) {
        var emptyData = '<p class="sk_sem">No se encontraron resultados...</p>';

        $('#list_posts').append(emptyData);
      }
    }
  });
</script>