$(document).ready(function () { // Al cargar documento.

    // Hacer la solicitud AJAX
    $.ajax({
        url: 'Funciones/ProductosAleatorios.php',
        type: 'GET',
        dataType: 'json',
        success: function (Datos) {
    
            window.productosPHP = Datos; // Generar variables globales
            precargarProductos();

           
        },
        error: function (error) {
            console.log('Error en la solicitud AJAX:', error);
        }
    });

    $.ajax({
        url: 'Funciones/BannerAleatorio.php',
        type: 'GET',
        dataType: 'json',
        success: function (Datos) {
    
            window.bannerPHP = Datos; // Generar variables globales
            precargarBanner();

           
        },
        error: function (error) {
            console.log('Error en la solicitud AJAX:', error);
        }
    });

});

function precargarProductos(){

    for(var i = 0; i < 6; i++){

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

function precargarBanner(){

    for(var i = 0; i < 1; i++){

        var Direccion_Auxiliar = bannerPHP[i].Archivo;
        var Direccion_Completa = "Admin/Archivos/"+ Direccion_Auxiliar;

        $("#Banner").attr("src", Direccion_Completa);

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