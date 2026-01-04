<?php
// Indicamos que el archivo contiene código PHP

// Definimos el texto original que vamos a analizar
$texto = "PHP no está muerto… solo sigue trabajando silenciosamente en el 80% de Internet";

// Convertimos todo el texto a minúsculas
// Aquí NO contamos ni recorremos nada todavía
// Solo modificamos el texto para que "PHP" y "php" sean iguales
$texto = strtolower($texto);

// Limpiamos el texto eliminando símbolos y números
// preg_replace recorre INTERNAMENTE el texto carácter por carácter
// Sustituye todo lo que NO sea letra o espacio por ""
$textoLimpio = preg_replace("/[^a-záéíóúñü ]/u", "", $texto);

// Convertimos el texto en un array de palabras
// explode SEPARA el texto usando el espacio " "
// Aquí es cuando aparecen las palabras como elementos de un array
$palabras = explode(" ", $textoLimpio);

/*
Ahora $palabras es un array como este:
[
  "php",
  "no",
  "está",
  "muerto",
  "solo",
  ...
]
*/

// Eliminamos palabras con menos de 3 letras
// array_filter RECORRE el array $palabras internamente
// La función anónima se ejecuta UNA VEZ por cada palabra
$palabrasFiltradas = array_filter($palabras, function($palabra) {

    // strlen cuenta los caracteres de UNA palabra
    // Aquí NO contamos palabras, solo decidimos si se queda o no
    return strlen($palabra) >= 3;
});

/*
Ahora $palabrasFiltradas contiene SOLO palabras válidas
Ejemplo:
[
  "php",
  "está",
  "muerto",
  "solo",
  ...
]
*/

// Contamos cuántas veces aparece cada palabra
// array_count_values RECORRE el array automáticamente
// Cuenta cuántas veces aparece cada valor
$recuento = array_count_values($palabrasFiltradas);

/*
$recuento es un array asociativo:
CLAVE   => VALOR
palabra => veces que aparece

Ejemplo:
[
  "php" => 1,
  "muerto" => 1,
  "solo" => 1,
  ...
]
*/

// Obtenemos SOLO las palabras repetidas
// array_filter ahora recorre $recuento
// PERO aquí lo que recibe es el NÚMERO de repeticiones
$repetidas = array_filter($recuento, function($cantidad) {

    // Aquí NO mostramos nada
    // Solo comprobamos si una palabra se repite más de una vez
    return $cantidad > 1;
});

// Contamos el número TOTAL de palabras válidas
// count NO recorre con foreach visible, pero cuenta los elementos del array
$totalPalabras = count($palabrasFiltradas);

// Mostramos el número total de palabras
echo "Número total de palabras: $totalPalabras<br><br>";

//Comprobamos si hay palabras repetidas
if (!empty($repetidas)) {

    // MOSTRAMOS texto informativo
    echo "Palabras repetidas:<br>";

    // Recorremos SOLO las palabras repetidas
    foreach ($repetidas as $palabra => $cantidad) {

        // AQUÍ MOSTRAMOS la palabra y cuántas veces se repite
        echo "$palabra: $cantidad veces<br>";
    }

    // Ordenamos el array completo de recuento
    // arsort RECORRE el array y lo ordena de mayor a menor
    arsort($conteo);

    //OBTENEMOS la palabra más repetida
    // array_key_first devuelve la PRIMERA CLAVE del array
    // Como está ordenado, es la más repetida
    $palabraMasRepetida = array_key_first($recuento);

    // MOSTRAMOS la palabra más repetida
    echo "<br>Palabra más repetida: $palabraMasRepetida<br>";

} else {

    // MOSTRAMOS este mensaje si ninguna palabra se repite
    echo "No hay palabras repetidas.<br>";
}


