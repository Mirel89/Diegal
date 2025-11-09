document.getElementById("menu").addEventListener("click",function(){
  document.getElementById("nav-menu").classList.toggle("mostrar");
});

$(document).ready(function(){
  
  $('.owl-carousel').owlCarousel({
    loop:true,
    margin:10,
    nav:true,
    responsive:{
        0:{
            items:1
        },
        600:{
            items:1
        },
        1000:{
            items:1
        }
    }
});

    
    
  $('.formulario-contacto').on('submit', function(event) {
    event.preventDefault();
    
    if($("#nombreapellido").val() == '' ){
      $('#form_status').html('<div class="wrong alert alert-danger" role="alert"> Ingrese sus nombres y apellidos</<div>');
    }else if( $("#empresa").val() == '' ){
      $('#form_status').html('<div class="wrong alert alert-danger" role="alert"> Ingrese su empresa</div>');
    }else if( $("#phone").val() == '' ){
      $('#form_status').html('<div class="wrong alert alert-danger" role="alert"> Ingrese su teléfono de contacto</div>');
    }else if( $("#email").val() == '' ){
      $('#form_status').html('<div class="wrong alert alert-danger" role="alert"> Ingrese su correo electrónico</div>');
    }else if( $("#mensaje").val()  == '' ){
      $('#form_status').html('<div class="wrong alert alert-danger" role="alert"> Ingrese el mensaje que quiere comunicarnos</div>');
    }else{
    
      jQuery('#form_status').html('<div class="loading alert alert-info">Enviando su mensaje...</div>');

      jQuery.ajax({
        url: 'mail.php',
        type: 'post',
        data: jQuery('.formulario-contacto').serialize(),
        complete: function(data) {
          jQuery('#form_status').html(data.responseText);
          $("#nombreapellido").val('');
          $("#empresa").val('');
          $("#phone").val('');
          $("#email").val('');
          $("#mensaje").val('');
          grecaptcha.reset();
        }
      });
    }  
  });
});

$(document).ready(function(){
  $(".button-escribenos").click(function(){

    if($(".button-escribenos").hasClass("visible") == true){
      var ancho = $(document).width();

      if(ancho > 499){
          $(".form-flotante-2").animate({"right": "-200px"}, 500, function(){
            $(".button-escribenos").removeClass("visible").addClass("oculto");
          });
      }else{
        $(".form-flotante-2").animate({"right": "-197px"}, 500, function(){
            $(".button-escribenos").removeClass("visible").addClass("oculto");
        });
      }

    }else{
      $(".form-flotante-2").animate({"right": "0"}, 500, function(){
        $(".button-escribenos").removeClass("oculto").addClass("visible");
      });
    }
  });
});



$(document).ready(function(){
  $('.form-flot').on('submit', function(event) {
    event.preventDefault();


    if($("#name").val() == '' ){
        bootbox.alert({size: "small", message: "Ingrese sus nombres y apellidos"});
      //$('#form_status').html('<div class="wrong alert alert-danger" role="alert"> Ingrese sus nombres y apellidos</<div>');
    }else if( $("#phone").val() == '' ){
      bootbox.alert({size: "small", message: "Ingrese su teléfono de contacto"});
      //$('#form_status_modal').html('<div class="wrong alert alert-danger" role="alert"> Ingrese su teléfono de contacto</div>');
    }else if( $("#email").val() == '' ){
      bootbox.alert({size: "small", message: "Ingrese su correo electrónico"});
      //$('#form_status_modal').html('<div class="wrong alert alert-danger" role="alert"> Ingrese su correo electrónico</div>');
    }else{
    
      jQuery('#form_status_modal') 
     // bootbox.alert({size: "small", message: "Enviando su mensaje..."});
     $(".enviar-mensaje").hide();
     $(".enviando-mensaje").show();

      jQuery.ajax({
        url: 'mail.php',
        type: 'post',
        data: jQuery('.form-flot').serialize(),
        complete: function(data) {
          bootbox.alert({size: "small", message: data.responseText});
          $(".enviar-mensaje").show();
          $(".enviando-mensaje").hide();
          //jQuery('#form_status_modal').html(data.responseText);
          $("#name").val('');
          $("#phone").val('');
          $("#email").val('');
        }
      });
    }  
  });
});