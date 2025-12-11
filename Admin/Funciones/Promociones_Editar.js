window.onload = Precargar;

var Id = IdPHP;

function Precargar(){

        var Nombre = NombrePHP
        var Direccion = DireccionPHP
        var Imagen = document.getElementById("Persona");

        document.getElementById("Nombre").value = Nombre;

        if(Direccion.length > 1){

            Imagen.src = "Archivos\\" + Direccion;

        }
}


function Validacion(event) {
     event.preventDefault();

    var Nombre = document.Formulario.Nombre.value;
    
   if(Nombre.length == 0){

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

        document.Formulario.method = "POST";
        document.Formulario.action = "Promociones_Salva_Editar.php"
        document.Formulario.submit();

   }

   return false;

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