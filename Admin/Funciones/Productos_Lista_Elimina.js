function Esconder(Id){

    $("#Elemento_"+ Id).hide();
    console.log("Elemento_" + Id);

}

function Eliminar(Id){

    var Confirmar  = confirm("¿Desea eliminar el empleado de la lista?");

    if(Confirmar){

        $.ajax({

            url : "Productos_Elimina.php",
            method : "POST",
            dataType : "text",
            data : { Id : Id},
            success: function(){

                Esconder(Id);
                

            },
            error: function(){


                console.log("Archivo no encontrado.");

            }
    
        });

    }

}