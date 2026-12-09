<?php
declare(strict_types = 1);

$nombreHotel = "Tocarema";
$fechaFundacion = 1949;
$cantidadDiasSolicitados = 7;

$servicio = (object) [
    "nombre" => "hospedaje",
    "precioDia" => 350000,
    "disponibilidad" => true,
    "categoria" => "exclusivo",
    "cantidadPersonas" => 2,
    "duracionDias" => 1
];

echo "<h1>Gestión de Servicios de Hoteles Girardot</h1>";
echo "<h2>Hoteles disponibles:</h2>";

echo "<p>Hotel: $nombreHotel</p>";
echo "<p>Año de fundación: $fechaFundacion</p> <br>";
echo "<h3>Datos del servicio:</h3>";
echo "<p>Nombre del servicio: $servicio->nombre</p>";
echo "<p>Precio del servicio: $servicio->precioDia</p>";
echo "<p>Disponibilidad: $servicio->disponibilidad</p>";
echo "<p>Categoría del servicio: $servicio->categoria</p>";
echo "<p>Cantidad de personas por servicio: $servicio->cantidadPersonas <br> Duración del servicio: $servicio->duracionDias dia</p>";
echo "<h3>Precuenta del Servicio Solicitado:</h3>";
echo "<p>
Servicio: $servicio->nombre <br>
Duración del Servicio: $cantidadDiasSolicitados dia(s)<br>
Precio Total a Pagar: $" . number_format($servicio->precioDia * $cantidadDiasSolicitados, 0, ",", ".") ." <br>
Categoria del Servicio: $servicio->categoria
</p>";
?>