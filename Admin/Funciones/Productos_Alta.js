function Validacion(){

     var Nombre = document.Formulario.Nombre.value;
     var Codigo = document.Formulario.Codigo.value;
     var Descripcion = document.Formulario.Descripcion.value;
     var Costo = document.Formulario.Costo.value;
     var Stock = document.Formulario.Stock.value;
     var Archivo = document.getElementById('Archivo');
     
    if(Nombre.length == 0 || Codigo.length == 0 || Descripcion.length == 0 || Costo === "" || Stock === ""  || Archivo.files.length == 0){
 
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
         document.Forma01.action = "Productos_Salva.php"
         document.Forma01.submit();
 
    }
 
    return false;
 
 }
 
 function validarStock(){
 
      var Stock = document.Formulario.Stock.value;
 
      if(Stock < 0){
 
           $("#Stock").val("");
           var Elemento = document.getElementById("Status");
           var Auxiliar = "Stock no puede contener un número negativo ( " + Stock + " )";
 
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
 
 function validarCosto(){
 
      var Costo = document.Formulario.Costo.value;
 
      if(Costo < 1){
 
           $("#Costo").val("");
           var Elemento = document.getElementById("Status");
           var Auxiliar = "Costo no puede contener un número negativo  o nulo ( " + Costo + " )";
           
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
 
 function CodigoDuplicado(Dato, Codigo){
 
      if(Dato > 0){
 
           $("#Codigo").val("");
           var Elemento = document.getElementById("Status");
           var Auxiliar = "El código " + Codigo + " se encuentra en uso.";
 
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
 
      var Codigo = $("#Codigo").val();
 
      $.ajax({
 
           url : "Funciones/Productos_Alta_Verificacion.php",
           method : "POST",
           dataType : "text",
           data : {Codigo : Codigo},
           success: function(Dato){
 
                CodigoDuplicado(Dato, Codigo);
 
 
           },
           error: function(){
 
                console.log("Archivo no encontrado.");
 
           }
      });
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