window.onload = Precargar;

function Precargar(){

    var Nombre = NombrePHP
    var Direccion = DireccionPHP;
    var Imagen = document.getElementById("Persona");
    var Contenedor = document.getElementById('Contenedor');

    console.log(Imagen);

    if(Direccion.length > 1){

        Imagen.src = "Archivos\\" + Direccion;

    }

    // Modificar las dimensiones de la imagen para que sea cuadrada, tomando como referencia el valor más bajo de altura y anchura.
    // Ambos se igualan al más bajo, para posteriormente ser aplicado el border raidus y quede perfectamente esferico y no un ovalo.
    // Aunque la imagen pierde calidad.

    var contenedorSize = Math.min(Contenedor.clientWidth, Contenedor.clientHeight); //
  
    Imagen.style.width = contenedorSize + 'px';
    Imagen.style.height = contenedorSize + 'px';

}
