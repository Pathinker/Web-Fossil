function Validacion(event) {
    event.preventDefault(); // Ver errores ya que la consulta por ajax me lo impide

    var Correo = document.getElementById("Correo").value;
    var Password = document.getElementById("Password").value;

    $.ajax({

        url: "Funciones/Login.php",
        method: "POST",
        dataType : "text",
        data: {Correo : Correo, Password : Password},
        success: function(Respuesta){

            Comprobar(Respuesta);

        },
        error: function(){

            console.log("Archivo no encontrado")

        }


    });

    return false;
          
}

function Comprobar(Respuesta){

    if(Respuesta == 1){

        window.location.href = 'Bienvenido.php';

    }else{

        var Auxiliar = "Usuario o Contraseña invalido.";

        $("#Status").html(Auxiliar);
        $("#Status").show();

        var Elemento = document.getElementById("Status");
        Elemento.classList.add("shake-elemento");

        setTimeout(function(){Elemento.classList.remove("shake-elemento")  }, 500); // Quitar y poner el elemento de sacudida

        setTimeout(function(){Elemento.classList.add("fade-elemento") }, 1000); // Poner desvanecido después de 3 segundos

        setTimeout(function(){           
             
        $('#Status').html('');
        $('#Status').hide();
        Elemento.classList.remove("fade-elemento"); 

        }, 3000); // Esperar 

    }


}

let datoPrevio = "";

function Ocultar() {

    const inputElement = document.getElementById("Auxiliar");
    const valorActual = inputElement.value;
    var Auxiliar = "";
  
    // Verificar si el usuario está borrando
    if (valorActual.length < datoPrevio.length && datoPrevio.length != 0){


         for(i = 0; i < datoPrevio.length - 1; i++){  // Me interesa seleccionar el dato previo, ya que el dato actual se encuentra con un valor menos por el borrado.

              Auxiliar += "*";    
         }
         
         datoPrevio = datoPrevio.slice(0, -1);  

      
    } else {
      // El usuario está ingresando, agregar un asterisco
      datoPrevio += valorActual.slice(-1);

         for(i = 0; i < valorActual.length; i++){

              Auxiliar += "*";    
         }

    }   

    // Establecer el valor oculto en el input
    $("#Auxiliar").val(Auxiliar);
    $("#Password").val(datoPrevio);
    
}
