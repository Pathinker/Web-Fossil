$(document).ready(function(){
    
    $.ajax({

        url: "Funciones/Productos_Consulta.php",
        type: "GET",  // Cambiado de "GER" a "GET"
        dataType: "json",
        data: { Id: IdPHP },  // Agregada coma después de la propiedad 'data'
        success: function (Datos) {
    
            window.productoPHP = Datos; // Generar variables globales
            console.log(productoPHP)
            cargarInformacion();

        },
        error: function (error) {
            console.log('Error en la solicitud AJAX:', error);
        }

    });

    $.ajax({
        url: 'Funciones/Productos_Detalles_Consulta.php',
        type: 'GET',
        dataType: 'json',
        data: { Id: IdPHP },
        success: function (Datos) {
    
            window.productosPHP = Datos; // Generar variables globales
            precargarProductos();

        },
        error: function (error) {
            console.log('Error en la solicitud AJAX:', error);
        }
    });


});

function cargarInformacion(){

    $("#Nombre").text(productoPHP["Nombre"]);
    $("#Precio").text("$" + productoPHP["Costo"]);
    $("#Codigo").text("Codigo: " + productoPHP["Codigo"]);
    $("#Stock").text("Stock: " + productoPHP["Stock"]);
    $("#Direccion").attr("src", "Admin/Archivos/" + productoPHP["Archivo"]);
    $("#Texto").text(productoPHP["Descripcion"]);

}

function precargarProductos(){

    for(var i = 0; i < 3; i++){

        var Nombre_Auxiliar = productosPHP[i].Nombre;
        var Costo_Auxiliar = productosPHP[i].Costo;
        var Direccion_Auxiliar = productosPHP[i].Archivo;
        var Direccion_Completa = "Admin/Archivos/"+ Direccion_Auxiliar;
        var Id_Auxiliar = productosPHP[i].Id;

        var idProducto = "#Imagen_" + (i + 1);

        $(idProducto).attr("src", Direccion_Completa);
        $("#Titulo_" + (i + 1)).text(Nombre_Auxiliar);
        $("#Precio_" + (i + 1)).text(Costo_Auxiliar + "$");
        $("#P_" + (i + 1)).attr("id", Id_Auxiliar);
        
    }
}

function Redireccionar(Elemento) {
    // Obtener la ID del elemento
    var Id = Elemento.id;

    // Construir la URL con el parámetro de consulta y la extensión .php
    var nuevaUrl = "Producto_Detalle.php?variable=" + encodeURIComponent(Id);

    // Redirigir a la nueva URL
    window.location.href = nuevaUrl;
}