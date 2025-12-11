function agregarProducto(Id_Producto){

        var Cantidad = document.getElementById("cantidad").value;
        
        $.ajax({

            url: "Insertar_Producto.php",
            data: {Id_Producto : Id_Producto, Cantidad : Cantidad},
            dataType: "text",
            method: "POST",
            success: function(){

                console.log("Exito");

            },
            error: function(){

                console.log("Archivo no encontrado");

            }

        });

}