<?php

$carrito = [
    ["producto" => "Portátil", "precio" => 1200, "cantidad" => 1],
    ["producto" => "Ratón", "precio" => 25, "cantidad" => 2],
    ["producto" => "Teclado", "precio" => 45, "cantidad" => 1],
];

function calcularTotal($carrito) {
    $total = 0; //variable donde iremos sumando el total
    // recorremos cada producto del carrito
    foreach ($carrito as $producto) {
        //
        $subtotal = $producto["precio"] * $producto["cantidad"];
        $total += $subtotal; 
    }

    return $total;
}

foreach ($carrito as $producto) {
    $subtotal = $producto["precio"] * $producto["cantidad"];

    echo "Producto: {$producto['producto']}<br>";
    echo "Precio unitario: {$producto['precio']} €<br>";
    echo "Cantidad: {$producto['cantidad']}<br>";
    echo "Subtotal: $subtotal €<br><br>";
}

$total = calcularTotal($carrito);

if ($total > 1000) {
    $descuento = 0.10;
} elseif ($total > 500) {
    $descuento = 0.05;
} else {
    $descuento = 0;
}

$montoDescuento = $total * $descuento;
$totalFinal = $total - $montoDescuento;

echo "<hr>";
echo "Total sin descuento: $total €<br>";
echo "Descuento aplicado: " . ($descuento * 100) . "%<br>";
echo "Total final: $totalFinal €<br>";
