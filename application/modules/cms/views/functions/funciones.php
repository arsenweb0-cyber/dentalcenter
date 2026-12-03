<script>
    var indice = 0;
    $(document).ready(function() {
    	if(window.location.hash == '#SUCCESS') {
        iziToast.success({
					title: '¡Acción exitosa!',
					message: 'Los datos han sido actualizados.',
					position: 'topCenter'
				});
      }

      if(window.location.hash == '#ERROR') {
        iziToast.error({
					title: 'Error',
					message: 'Hubo un error al guardar los datos.',
					position: 'topCenter'
				});
      }

      if(window.location.hash == '#ERROR_MAIL') {
        iziToast.error({
          title: 'Error',
          message: 'Los datos fueron guardados, pero hubo un error al enviar el mensaje al usuario correspondiente.',
          position: 'topCenter'
        });
      }

        // PUBLICACIONES

        $("#FORM-CAT").submit(function(event) {
          event.preventDefault();
          var url_form = "<?= base_url('cms'); ?>/entradas/add_cat_ajax";
          var formdata = $(this).serialize();

          $.ajax({
              type: "POST",
              url: url_form,
              data: formdata,
              success: function(result){
                  $('#CAT-LIST').append(result);
                  $('#ADD_CAT').modal('hide');
              },
              error: function(res){
                  // alert(res);
              }
          });
        });

        $("#FORM-TAG").submit(function(event) {
          event.preventDefault();
          var url_form = "<?= base_url('cms'); ?>/entradas/add_tag_ajax";
          var formdata = $(this).serialize();

          $.ajax({
              type: "POST",
              url: url_form,
              data: formdata,
              success: function(result){
                  $('#TAG-LIST').append(result);
                  $('#ADD_TAG').modal('hide');
              },
              error: function(res){
                  // alert(res);
              }
          });
        });
        
        //UPLOAD
        $('.iframe-btn').fancybox({'width':880,'height':570,'type':'iframe','autoScale':false});

        $("#timepicker").timepicker({
          icons: {
            up: 'fas fa-chevron-up',
            down: 'fas fa-chevron-down',
          },
          showMeridian: false,
          showSeconds: true
        });

        var UploadPostMedia = function (context) {
          var ui = $.summernote.ui;

          // create button
          var button = ui.button({
            contents: '<i class="fas fa-images">',
            tooltip: 'Agregar imagenes',
            click: function (e) {
              $.fancybox.open('<iframe width="880" height="570" frameborder="0" autoscale="false" src="<?= base_url(); ?>filemanager/dialog.php?akey=Ho57ixUz1&type=2&amp;field_id=fieldIMGEDITOR&amp;relative_url=1&amp;multiple=0" style="width: 100%;height: 700px;"></iframe>');
            }
          });

          return button.render();   // return button as jquery object
        }

        $('#summernote_post').summernote({
          dialogsInBody: true,
          height: 300,
          toolbar: [
            ['style'],
            ['style', ['bold', 'italic', 'underline', 'clear']],
            ['font', ['strikethrough']],
            ['fontsize', ['fontsize']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['height', ['height']],
            ['picture', ['uploadpostmedia']],
            ['codeview', ['fullscreen'],],
          ],
          buttons: {
            uploadpostmedia: UploadPostMedia
          }
        });
    });

    function responsive_filemanager_callback(field_id){
        //console.log(field_id);
        if(field_id=='galeria_add'){
            //es en editar propiedad
            var id_auto = $('input#IDAUTO').val();
            console.log(id_auto);
            var valor = $('#'+field_id).val();
            var url_form = "<?= base_url('cms'); ?>/autos/add_gal_ajax";
            $.ajax({
                type: "POST",
                url: url_form,
                data: {id_auto:id_auto, valor:valor},
                success: function(res){
                    console.log(res);
                    $('#galeria').append(res);
                },
                error: function(res){
                    // alert(res);
                }
            });
        }else{
            if(field_id=='galeria360_add'){
                //es en editar propiedad
                var id_auto = $('input#IDAUTO').val();
                console.log(id_auto);
                var valor = $('#'+field_id).val();
                var url_form = "<?= base_url('cms'); ?>/autos/add_gal360_ajax";
                $.ajax({
                    type: "POST",
                    url: url_form,
                    data: {id_auto:id_auto, valor:valor},
                    success: function(res){
                        console.log(res);
                        $('#galeria360').append(res);
                    },
                    error: function(res){
                        // alert(res);
                    }
                });
            }else{
                if(field_id=='gal_add'){
                    var valor = $('#'+field_id).val();
                    var myArray = valor.split(',');
                    var apn = '';
                    // console.log(valor);
                    // console.log('Es array ? '+ myArray[0]);
                    if(myArray.length>1){
                        $.each(JSON.parse(valor), function (index, value) {
                            apn = '<div class="col-sm-1" id="GAL_'+indice+'"><div class="gallery-object" style="background-image: url(<?= base_url('source'); ?>/'+value+');"><a href="#" onclick="myFunction(GAL_'+indice+')" class="delete_s"><i class="fas fa-times"></i></a><input type="hidden" name="gales[]" value="'+value+'"></div></div>';
                            $('#galeria').append(apn);
                            indice++;
                        });
                    }else{
                        apn = '<div class="col-sm-1" id="GAL_'+indice+'"><div class="gallery-object" style="background-image: url(<?= base_url('source'); ?>/'+valor+');"><a href="#" onclick="myFunction(GAL_'+indice+')" class="delete_s"><i class="fas fa-times"></i></a><input type="hidden" name="gales[]" value="'+valor+'"></div></div>';
                        $('#galeria').append(apn);
                        indice++;
                    }
                }else{
                  if(field_id=='fieldIMGEDITOR') {
                    var valor = $('#'+field_id).val();
                    var src = '<?= base_url('source'); ?>/'+valor;
                    console.log(src);

                    var image = $('<img>').attr('src', src);
                    $('#summernote_post').summernote("insertNode", image[0]);
                  } else {
                    var valor = $('#'+field_id).val();
                    var src = '<?= base_url('source'); ?>/'+valor;
                    console.log(src);
                    // $('.'+field_id).attr('src', src);
                    $('.'+field_id).attr('data-image', src);
                    $('.'+field_id).attr('href', src);
                    $('.'+field_id).attr('style', 'background-image: url('+src+');');
                  }
                }
            }
        }
    }
    function myFunction(item) {
        event.preventDefault();
        item.remove();
    }
    $('.delete_gal').click(function(event) {
        event.preventDefault();
        /* Act on the event */
        var id_gal = $(this).attr('data-gal');
        var url_form = '<?= base_url('cms'); ?>/autos/del_gal_ajax';
        var error = 'Error';

        $.ajax({
            type: "POST",
            url: url_form,
            data: { id_gal:id_gal },
            success: function(res){
                console.log('Elemento '+id_gal+' eliminado');
                $('#GAL_'+id_gal).remove();
            },
            error: function(res){
                // alert(res);
            }
        });
    });
</script>
