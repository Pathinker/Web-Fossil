function obtenerValores() {
    // Obtener valores de los elementos
    var Nombre = document.getElementById("nombre").value;
    var Correo = document.getElementById("correo").value;
    var Asunto = document.getElementById("asunto").value;
    var Mensaje = document.getElementById("mensaje").value;

    // Hacer algo con los valores (en este caso, imprimir en la consola)
 
    if(Nombre.length == 0 || Correo.length == 0 || Asunto.length == 0 || Mensaje.length ==0){

        alert("Faltan Campos por Llenar");

        return false;
    }
    else{

        enviar(Nombre, Correo, Asunto, Mensaje);

    }

    return false;

}

function enviar(Nombre, Correo, Asunto, Mensaje){

    //event.preventDefault(); 

    $.ajax({

        url: "Funciones/Correo.php",
        method: "POST",
        data: {Nombre : Nombre, Asunto : Asunto, Mensaje : Mensaje},
        dataType: "text",
        success: function (Datos) { 

            console.log(Datos);

        },
        error: function(){

            console.log("Archivo no encontrado");

        }

    });

}