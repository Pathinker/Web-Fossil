cantidadProductos = NumeroPHP;

$(document).ready(function (){ // Al cargar documento.

    // Hacer la solicitud AJAX
    $.ajax({
        url: 'Funciones/Productos_Mostrar.php',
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

});

 
function precargarProductos(){

    divProductos = document.getElementsByClassName("lista-todos-productos")[0]

    for(i=0;i<cantidadProductos;i++){

        var Id = productosPHP[i].Id;
        var Nombre_Auxiliar = productosPHP[i].Nombre;
        var Descripcion = productosPHP[i].Descripcion;
        var Costo_Auxiliar = productosPHP[i].Costo;
        var Direccion_Auxiliar = productosPHP[i].Archivo;
        var Direccion_Completa = "Admin/Archivos/"+ Direccion_Auxiliar;
        var Id_Auxiliar = productosPHP[i].Id;

        nuevoDiv = document.createElement("div")
        nuevoDiv.classList.add("producto")
        divProductos.appendChild(nuevoDiv)

        nuevoImg = document.createElement("img")
        nuevoImg.src = Direccion_Completa
        nuevoH1 = document.createElement("h1")
        nuevoP = document.createElement("p")
        nuevoA = document.createElement("a")
        nuevoA.href = "Producto_Detalle.php?variable="+Id;
        nuevoA.id = Id

        nuevoH1.textContent = Nombre_Auxiliar;
        nuevoP.textContent = Descripcion
        nuevoA.textContent ="Detalles"

        nuevoDiv.appendChild(nuevoImg)
        nuevoDiv.appendChild(nuevoH1)
        nuevoDiv.appendChild(nuevoP)
        nuevoDiv.appendChild(nuevoA)
    }

}