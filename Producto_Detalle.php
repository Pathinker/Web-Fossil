<?php

    $Id = $_REQUEST['variable'];

    echo '<script> var IdPHP = ' . json_encode($Id) . '; </script>';


?>


<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src = "Jquery/jquery-3.3.1.min.js" type = "text/javascript"></script>
    <script src = "Funciones/Productos_Detalles.js" type = "text/javascript"></script>
    <script src = "Funciones/Agregar_Producto.js" type = "text/javascript"></script>
    <title>GatoBlanco</title>
    <link rel="stylesheet" href="style.css">

</head>

<body>

    <section class="navegador">

        <nav>

            <div class="logo">

                <a href=""><img src="gato-blanco-logo-FC1422A5DE-seeklogo.com.png" alt=""></a>

            </div>

            <div class="secciones">

                <a href="Index.php">Home</a>
                <a href="Productos.php">Productos</a>
                <a href="Contacto.php">Contacto</a>
                <a href="Carrrito.php">Carrito</a>

            </div>

        </nav>

    </section>

    <section class="visualizar-producto">

        <div class="datos-producto">

            <img src="src/imgproductos/4.webp" alt="" id = "Direccion">

            <div>

                <h1 id = "Nombre">Comida para gato Cat Chow</h1>

                <h3 id = "Precio">Precio: 250$</h3>

                <p id = "Codigo">Codigo:125638</p>

                <p id = "Stock">Stock: 35</p>

                <p id = "Texto"></p>

                <label for="cantidad">Agregar</label>
                
                <input  name="cantidad" type="number" min="1" max="30"><br>

                <button onclick = "agregarProducto(<?php echo $Id ?>);" >Añadir</button> 

            </div>

        </div>

        <div class="productos-relacionados">

            <div class="producto">

                <img src="src/imgproductos/1.webp" alt="" id = "Imagen_1">

                <h2 id = "Titulo_1">Comida para gato</h2>

                <p id = "Precio_1">250$</p>

                <a id = "P_1" onclick = "Redireccionar(this);">Ver</a>

            </div>

            <div class="producto">

                <img src="src/imgproductos/2.webp" alt="" id = "Imagen_2">

                <h2 id = "Titulo_2">Comida para perro</h2>

                <p id = "Precio_2">250$</p>

                <a id = "P_2" onclick = "Redireccionar(this);">Ver</a>

            </div>
            <div class="producto">

                <img src="src/imgproductos/3.webp" alt=""  id = "Imagen_3">

                <h2 id = "Titulo_3">Antipulgas collar</h2>

                <p id = "Precio_3">250$</p>

                <a id = "P_3" onclick = "Redireccionar(this);">Ver</a>

            </div>
            
        </div>
    </section>
    <footer >
        <h1>Todos los derechos reservados a GatoBlanco®</h1>
        <h2>Siguenos en:</h2>
        <div class="redes">
            <a href="">@GatoBlanco<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-brand-instagram" width="52" height="52" viewBox="0 0 24 24" stroke-width="2" stroke="#ffffff" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M4 4m0 4a4 4 0 0 1 4 -4h8a4 4 0 0 1 4 4v8a4 4 0 0 1 -4 4h-8a4 4 0 0 1 -4 -4z" />
                <path d="M12 12m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" />
                <path d="M16.5 7.5l0 .01" />
              </svg></a>
            <a href="">@GatoBlanco<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-brand-tiktok" width="52" height="52" viewBox="0 0 24 24" stroke-width="2" stroke="#ffffff" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M21 7.917v4.034a9.948 9.948 0 0 1 -5 -1.951v4.5a6.5 6.5 0 1 1 -8 -6.326v4.326a2.5 2.5 0 1 0 4 2v-11.5h4.083a6.005 6.005 0 0 0 4.917 4.917z" />
              </svg></a>
            <a href="">@GatoBlanco<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-brand-facebook" width="52" height="52" viewBox="0 0 24 24" stroke-width="2" stroke="#ffffff" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M7 10v4h3v7h4v-7h3l1 -4h-4v-2a1 1 0 0 1 1 -1h3v-4h-3a5 5 0 0 0 -5 5v2h-3" />
              </svg></a>
        </div>
    </footer>
</body>
<script src="main.js"></script>
</html>