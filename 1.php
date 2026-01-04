<?php //indica a php que el archivo contiene codigo php

//crear array para estudiantes
$estudiantes = [
    "Ana" => [8, 7, 9],
    "Luis" => [5, 6, 4],
    "María" => [10, 9, 10],
    "Carlos" => [6, 6, 6]
];

// crear funcion calcularpromedio
function calcularPromedio($notas) {
    return array_sum($notas) / count($notas);
}

//creamos funcion reutilizable, $notas sera un array de números
// array_sum($notas) suma todas las notas, count($notas) cuenta cuantas notas hay en el array

//creamos variables 
$aprobados = 0; //contar aprobados
$suspendidos = 0; // contar suspensos
$mejorEstudiante = ""; // guardar el nombre del mejor
$mejorPromedio = 0; // guardar la nota más alta

//recorremos los estudiantes
foreach ($estudiantes as $nombre => $notas) {
    $promedio = calcularPromedio($notas); // calcular promedio de cada estudiante, llamamos a la funcion de antes, le pasamos las notas, guardamos el resultado en $promedio
    echo "Estudiante: $nombre<br>";
    echo "Promedio: " . number_format($promedio, 2) . "<br>"; //number_format muestra dos decimales

    if ($promedio >= 6) {
        echo "Estado: Aprobado<br><br>";
        $aprobados++;
    } else {
        echo "Estado: Suspenso<br><br>";
        $suspendidos++;
    }
    
    if ($promedio > $mejorPromedio) {
        $mejorPromedio = $promedio;
        $mejorEstudiante = $nombre;
    }    

}

echo "<hr>";
echo "Aprobados: $aprobados<br>";
echo "Suspendidos: $suspendidos<br>";
echo "Mejor estudiante: $mejorEstudiante ($mejorPromedio)<br>";
