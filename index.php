<?php
//cargarmos los nombres de las  imagenes en un vector
$imagenes= ["conejo.jpeg", "gato.jpeg", "hanster.jpg", "perro.webp","leon.avif"];
//sacamos una imagen aleatoria utilizando una imagen
$indiceAleatorio = array_rand($imagenes);

$imagenSeleccionada = $imagenes[$indiceAleatorio];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container text-center">
    <h1>Generador de imagenes al azar!</h1>
    <h2 class="fs-5">Developer : @juan</h2>
    <!--generador de imagenes-->
  <div>
    <img class="rounded"  src="image/<?php echo $imagenSeleccionada; ?>" alt=""  title="<?php echo $imagenSeleccionada; ?>">
  </div>
<!-- Boton para recargar imagenes-->
 <div class="mt-3 d-grid gap-2 d-md-block ">
  <form action="" method="post" >
    <button class="btn btn-outline-primary"  type="submit">Mostrar otra imagen</button>
  </form>
  </div>
  </div>