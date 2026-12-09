<?php
declare(strict_types=1);

function calculadorValorStock(int $cantidad, float $precioUnitario): float {
    return $cantidad * $precioUnitario;
}

$producto = [
    "sku" => "PROD-GID-104",
    "descripcion" => "Aire Acondicionado Inventer 12000 BTU",
    "stock" => 15,
    "precio_costo" => 1450000.50,
    "activo" => true
];

$prodObj = (object)$producto;

$totalStock = calculadorValorStock($prodObj->stock, $prodObj->precio_costo);

echo "<h1>REPORTE DE INVENTARIO - SUCURSAL GIRARDOT</h1>";
echo "SKU: " . $prodObj->sku . "<br>";
echo "Producto: " . $prodObj->descripcion . "<br>";
echo "Unidades en Stock: " . $prodObj->stock . "<br>";
echo "Valor Total Stock: $" . number_format($totalStock, 2) . "COP<br><hr>"
?>