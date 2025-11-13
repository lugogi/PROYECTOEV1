<?php
// ===============================
//  PROYECTO: LAS CABRAS DE SATURNO
// ===============================
//
// Contexto: La colonia Capra Majoris, en los anillos de Saturno,
// ha sido impactada por bolas de queso ardiente procedentes del
// cinturón de Meteorquesos. Este programa ayudará a los técnicos
// a analizar los daños y calcular las pérdidas (y ganancias).
//
// Simbología del mapa ($capraMajoris):
// "0" -> terreno rocoso
// "~" -> atmósfera de metano
// "C" -> zona habitada (corrales de cabras)
//
// Los impactos se almacenan en el array $impacts
// como coordenadas [fila, columna].
//
// =========================================
// MAPA ORIGINAL DE CAPRA MAJORIS
// =========================================

$capraMajoris = [
    ['~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '0', '0', 'C', '0', 'C', '0', '0', 'C', '0', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '0', '0', '0', '0', '0', '0', 'C', '0', '0', '0', '0', 'C', '0', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '0', '0', '0', '0', '0', 'C', 'C', '0', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '~', '0', '0', '0', '0', '0', 'C', '0', '0', 'C', 'C', 'C', '0', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '0', '0', '0', 'C', '0', 'C', 'C', '0', '0', '0', '0', '0', '0', '0', 'C', '0', '0', '0', 'C', '0', '0', '~'],
    ['~', '~', '~', '~', '~', '~', '0', '0', 'C', '0', '0', '0', 'C', '0', '0', '0', '0', '0', '0', 'C', '0', '0', '0', '~'],
    ['~', '~', '~', '~', '~', '~', '~', '~', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '~'],
    ['~', '~', '~', '~', '~', '0', '0', 'C', '0', '0', '0', '0', '0', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '0', '0', '0', '0', '0', 'C', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '~', '~', '~'],
    ['~', '~', '~', '0', '0', '0', '0', '0', '0', '0', 'C', '0', '0', '0', '0', '0', '0', '0', '0', '~', '~', '~', '~', '~'],
    ['~', '0', '0', '0', '0', '0', '0', '0', '0', 'C', '0', '0', '0', 'C', '0', '0', '0', '0', '0', 'C', '0', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '~', '~', '~', '~', '0', '0', '0', '0', 'C', '0', '0', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '~', '~', '~', '~', '0', '0', '0', 'C', 'C', 'C', '0', '0', 'C', '0', '0', '0', '~', '~', '~'],
    ['~', '~', '~', '~', '0', 'C', 'C', '0', '0', 'C', '0', '0', '0', 'C', '0', '0', '0', '0', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '0', 'C', '0', '0', '0', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '~', '~', '~', '0', '0', '0', 'C', '0', '0', '0', '0', '0', 'C', '0', 'C', '0', '0', '0', '~'],
    ['~', '~', '~', '0', 'C', '0', '0', '0', '0', '0', '0', '0', '0', 'C', '0', '0', '0', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '~', '~', '~', '~', '0', '0', '0', 'C', '0', '0', 'C', '0', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '0', '0', '0', '0', 'C', '0', '0', '0', '0', 'C', '0', '~', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', 'C', '0', '0', '0', '0', '0', '0', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '0', '0', '0', '0', '0', 'C', '0', '0', '0', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~'],
    ['~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~', '~']
];

// Coordenadas [fila, columna] de los impactos de queso
$impacts = [
    [20, 4],
    [2, 13],
    [13, 12],
    [3, 17],
    [2, 13],
    [5, 19],
    [6, 18],
    [5, 2],
    [20, 13],
    [9, 7],
    [5, 9],
    [15, 16],
    [16, 13],
    [16, 9],
    [16, 0],
    [3, 19],
    [19, 8],
    [1, 16],
    [18, 4],
    [21, 23],
    [7, 17],
    [22, 15],
    [21, 6],
    [14, 8],
    [12, 23],
    [7, 7],
    [22, 4],
    [3, 21],
    [2, 3],
    [8, 11],
    [0, 4],
    [7, 21],
    [11, 4],
    [7, 15],
    [6, 17],
    [5, 19],
    [4, 19],
    [4, 7],
    [23, 21],
    [15, 20],
    [2, 9],
    [21, 2],
    [1, 13],
    [7, 10],
    [21, 5],
    [13, 17],
    [2, 14],
    [11, 14],
    [22, 17],
    [18, 22],
    [2, 23],
    [3, 1],
    [18, 6],
    [17, 12],
    [18, 18],
    [20, 2],
    [3, 14],
    [11, 21],
    [6, 5],
    [6, 2],
    [12, 23],
    [18, 18],
    [21, 6],
    [10, 12],
    [5, 4],
    [16, 19],
    [8, 10],
    [12, 21],
    [15, 1],
    [20, 14],
    [3, 20],
    [6, 19],
    [20, 13],
    [15, 4],
    [10, 2],
    [5, 16],
    [20, 1],
    [12, 13],
    [11, 5],
    [12, 14],
    [8, 3],
    [6, 8],
    [19, 7],
    [16, 9],
    [13, 20],
    [3, 5],
    [1, 0],
    [20, 14],
    [12, 21],
    [12, 16],
    [15, 7],
    [9, 1],
    [1, 18],
    [20, 6],
    [8, 6],
    [22, 1],
    [10, 22],
    [19, 19],
    [7, 16],
    [8, 8]
];


// =========================================
// ESCRIBE AQUÍ LA DEFINICIÓN DE LAS FUNCIONES
// =========================================

function mostrarMapa($mapa) {
    foreach ($mapa as $fila) {                    // Recorre cada fila del mapa
        foreach ($fila as $celda) {               // Recorre cada celda dentro de la fila
            echo $celda . " ";                    // Muestra el contenido de la celda
        }
        echo "<br>";
    }
}

function aplicarImpactos($mapa, $impactos) {      // Recorre cada impacto
    foreach ($impactos as $impacto) {             // Cada impacto tiene formato [fila, columna]
        $fila = $impacto[0];  
        $columna = $impacto[1];  

        if ($mapa[$fila][$columna] == "C") {     // Si en esa posición hay un corral ("C"), se convierte en "Q"
            $mapa[$fila][$columna] = "Q";
        }
    }
    return $mapa;                                 // Devuelve el mapa modificado
}

function contarCabrasAfectadas($mapa) {           // Cuenta las cabras afectadas (celdas con "Q")
    $cabrasPorCelda = 3000;                       // Cada celda "Q" representa 3000 cabras
    $totalCabras = 0;                             // Inicializa el contador de cabras afectadas

    foreach ($mapa as $fila) {              // Recorre cada fila del mapa
        foreach ($fila as $celda) {       // Recorre cada celda de la fila
            if ($celda == "Q") {              // Si la celda es un corral afectado ("Q")
                $totalCabras += $cabrasPorCelda;  // Solo si la celda/corral esta afectada ("Q"), suma las cabras afectadas
            }
        }
    }

    return $totalCabras;
}

function mapaDañosTotales($mapa, $impactos) {    // Recorre cada impacto
    foreach ($impactos as $i) {                  // Cada impacto tiene formato [fila, columna]
        $f = $i[0];                              //fila
        $c = $i[1];                              //columna

       if ($mapa[$f][$c] == 'C') {  // Si en esa posición hay un corral ("C"), se convierte en "Q"
    $mapa[$f][$c] = 'Q';
} elseif ($mapa[$f][$c] == '0') {  // Si en esa posición hay terreno rocoso ("0"), se convierte en "X"
    $mapa[$f][$c] = 'X';
} elseif ($mapa[$f][$c] == '~') {  // Si en esa posición hay atmósfera ("~"), se convierte en "S"
    $mapa[$f][$c] = 'S';
}

    }
    return $mapa;
}

function estimarCosteDaños($mapa) {
    $costeRoca = 75000;       // Coste por km de terreno rocoso dañado ("X")
    $costeHabi = 250000;    // Coste por km de zona habitable dañado ("Q")
    $total = 0;               // Acumulador del coste total

    foreach ($mapa as $fila) {                // Recorre las filas del mapa
        foreach ($fila as $celda) {           // Recorre cada celda de la fila
            if ($celda == "X") $total += $costeRoca;      // Daño en roca
            elseif ($celda == "Q") $total += $costeHabi; // Daño en zona habitable
        }
    }

    return $total;             // Devuelve el coste total en euros
}

function contarAtmosferaTotal($mapa) {
    $total = 0;                             // Contador de celdas con atmósfera

    foreach ($mapa as $fila) {              // Recorre cada fila del mapa
        foreach ($fila as $celda) {         // Recorre cada celda
            if ($celda == "~"){
                $total++;                    // Si hay atmósfera, suma una unidad
            }
        }
    }

    return $total;                          // Devuelve el total de atmósfera
}

function contarAtmosferaAfectada($mapa, $mapaOriginal) {    
    $total = 0;                           // Contador de celdas de atmósfera afectada
    for ($i = 0; $i < count($mapa); $i++) {  // Recorre cada fila
        for ($j = 0; $j < count($mapa[$i]); $j++) {  // Recorre cada columna
            // Solo contamos si originalmente era atmósfera y ahora está afectada
            if ($mapaOriginal[$i][$j] == "~" && $mapa[$i][$j] == "S") {  // Si la celda era atmósfera y ahora está afectada Incrementa el contador
                $total++;                 
            }
        }
    }
    return $total;                        // Devuelve el total de atmósfera afectada
}

function calcularRecaudacion($atmTotal, $atmAfectada) {
    $toneladasTotales = 1000;                // Total de toneladas de peces gaseosos
    $eurosPorKg = 7;                         // Precio de cada kg de pez
    $kgPorTonelada = 1000;                   // Conversión a kg

    // Calculamos la fracción afectada y la recaudación
    $fraccion = $atmAfectada / $atmTotal;    // Parte de atmósfera afectada
    $toneladasAprovechadas = $toneladasTotales * $fraccion;  // Toneladas de peces aprovechadas
    $recaudacion = $toneladasAprovechadas * $kgPorTonelada * $eurosPorKg;  // Recaudación en euros

    return $recaudacion;                     // Devuelve la recaudación en euros
}

// =========================================
// ESCRIBE AQUÍ TU PROGRAMA PRINCIPAL
// =========================================
echo "<h2> 🌌 Mapa original de Capra Majoris:</h2>";

mostrarMapa($capraMajoris);                       // Muestra el mapa original

echo "<br><h2> 🌕 Corrales quesificados:</h2>";

$aplicarimpactos = aplicarImpactos($capraMajoris, $impacts); // Aplica los impactos al mapa y muestra uno nuevo
mostrarMapa($aplicarimpactos);

$cabrasAfectadas = contarCabrasAfectadas($aplicarimpactos);   // Cuenta las cabras afectadas

// Calcular litros de desodorante necesarios
$mlPorCabra = 10;                             // mililitros de desodorante necesarios por cabra
$litrosNecesarios = ($cabrasAfectadas * $mlPorCabra) / 1000; // convertir ml a litros
echo "<br>";

//mostrar los resultados
echo "<strong>🐐 Cabras afectadas: </strong>";
echo $cabrasAfectadas . " cabras<br>";

// Mostrar litros de desodorante necesarios
echo "<strong>🧴 Litros de desodorante necesarios: </strong>";
echo $litrosNecesarios . " litros";
echo "<br>";

// Mostrar el mapa con todos los daños
echo "<h2>🔧 Mapa con total de los daños:</h2>";
$mapaDaños = mapaDañosTotales($capraMajoris, $impacts);   //aplicar todos los daños al mapa
mostrarMapa($mapaDaños);                   //mostrar el mapa con todos los daños

$costeTotal = estimarCosteDaños($mapaDaños);

echo "<br>";
echo "<strong>💸 Coste total de la limpieza:  </strong>";
echo $costeTotal . " $<br>";

$atmTotal = contarAtmosferaTotal($capraMajoris);         //contar atmósfera total
$atmAfectada = contarAtmosferaAfectada($mapaDaños, $capraMajoris);  //contar atmósfera afectada

echo "<br><strong> Atmosfera total: </strong>" . $atmTotal . " km²<br>"; //prueba para mostrar atmósfera total despues borrar
echo "<strong> Atmosfera afectada: </strong>" . $atmAfectada . " km²<br>";  //prueba para mostrar atmósfera afectada despues borrar

$recaudacion = number_format(calcularRecaudacion($atmTotal, $atmAfectada), 0, '', '.');  //formatear recaudación
$diferencia = number_format($costeTotal - calcularRecaudacion($atmTotal, $atmAfectada), 0, '', '.');  //formatear diferencia

echo "<br><br>";
echo "<strong>🐟 Recaudación solidaria esperada: </strong>" . $recaudacion . " €<br>";
echo "<strong>📋Daños netos estimados: </strong>" . $diferencia . " €<br>";

?>