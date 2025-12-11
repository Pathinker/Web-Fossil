function Validacion(){

    var Nombre = document.Formulario.Nombre.value;
    var Apellidos = document.Formulario.Apellidos.value;
    var Correo = document.Formulario.Correo.value;
    var Password = document.Formulario.Password.value;
    var Rol = document.Formulario.Rol.value;
    var Archivo = document.getElementById('Archivo');
    
   if(Nombre.length == 0 || Apellidos.length == 0 || Correo.length == 0 || Password.length == 0 || 1 > Rol || Archivo.files.length == 0){

          var Elemento = document.getElementById("Status");

          $("#Status").html("Faltan campos por llenar.");
          $("#Status").show();

          Elemento.classList.add("shake-elemento");

          setTimeout(function(){Elemento.classList.remove("shake-elemento")  }, 500); // Quitar y poner el elemento de sacudida

          setTimeout(function(){Elemento.classList.add("fade-elemento") }, 1000); // Poner desvanecido después de 3 segundos

          setTimeout(function(){           
               
          $('#Status').html('');
          $('#Status').hide();
          Elemento.classList.remove("fade-elemento"); 

          }, 3000); // Esperar 


          return false;

   }
   else{

        document.Forma01.method = "POST";
        document.Forma01.action = "Empleados_Salva.php"
        document.Forma01.submit();

   }

   return false;

}

function CorreoDuplicado(Dato, Correo){

     if(Dato > 0){

          $("#Correo").val("");
          var Elemento = document.getElementById("Status");
          var Auxiliar = "El correo " + Correo + " se encuentra en uso.";

          $("#Status").html(Auxiliar);
          $("#Status").show();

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

function Verificar(){

     var Correo = $("#Correo").val();

     $.ajax({

          url : "Funciones/Empleados_Alta_Verificacion.php",
          method : "POST",
          dataType : "text",
          data : {Correo : Correo},
          success: function(Dato){

               CorreoDuplicado(Dato, Correo);


          },
          error: function(){

               console.log("Archivo no encontrado.");

          }
     });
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

function cargarImagen(){

     const Archivo = document.getElementById('Archivo');
     const ImagenPrevia = document.getElementById('Persona');

     const Imagen = Archivo.files[0];

     if(Imagen){

          const Lectura = new FileReader(); // Leer Archivo

          Lectura.onload = function (Dato) {

               // Asignar la nueva imagen al elemento de la vista previa
               ImagenPrevia.src = Dato.target.result;

           };

           Lectura.readAsDataURL(Imagen);
     }

}