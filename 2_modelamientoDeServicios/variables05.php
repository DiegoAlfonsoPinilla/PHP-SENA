<?php
declare(strict_types = 1);

$verduras = [
    "verdura1" => "Lechuga",
    "verdura2" => "Cebolla"
];

echo "Esto es una variable arreglo con propiedades: $verduras[verdura1] <br>";

$frutas = (object) [
    "fruta1" => "Pera",
    "fruta2" => "Manzana"
];

echo "Esto es una variable objeto: $frutas->fruta1 <br>";

?>