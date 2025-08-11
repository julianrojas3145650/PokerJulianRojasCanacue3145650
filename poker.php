<?php

function repartirCartas() {

    $valores = ["As", "2", "3", "4", "5", "6", "7", "8", "9", "10", "J", "Q", "K"];
    $palos = ["Diamantes", "Treboles", "Picas", "Corazones"];
    $Mazo = [];

    foreach ($palos as $palo) {
     foreach ($valores as $valor) {    
        $Mazo[] = "$valor de $palo";
     }
    }

    shuffle($Mazo);
    return array_slice($Mazo, 0, 5);
}

function mostrarCartas($cartas) {
    echo "Tus cartas: " . implode (", ", $cartas) . PHP_EOL;
}

function evaluarMano($cartas) {
    $valoresMap = ["As" => 14, "K" => 13, "Q" => 12, "J" => 11, "10" => 10, "9" => 9, "8" => 8, "7" => 7, "6" => 6, "5" => 5, "4" => 4, "3" => 3, "2" => 2];
    $valores = [];
    $palos = [];

    foreach ($cartas as $carta) {
        list($valor, $palo) = explode(" de ", $carta);
        $valores[] = $valoresMap[$valor];
        $palos[] = $palo;
    }

    sort($valores);
    $valorescontar = ($valores);
    $paloscontar = ($palos);

    $esColor = (max($paloscontar) == 5);

    $valoresUnicos = ($valores);
    $esEscalera = false;

    if (count($valoresUnicos) == 5 && max($valoresUnicos) - min($valoresUnicos) == 4) {
        $esEscalera = true;
    }
    if ($valoresUnicos == [2, 3, 4, 5, 14]) {
        $esEscalera = true;
    }

    $etapas = 0;
    while (true) {
        $etapas++;
        switch ($etapas) {
            case 1:
                if ($esColor && $valoresUnicos === [10, 11, 12, 13, 14]) { 
                    echo "Escalera Real" . PHP_EOL; break 2; 
                }
                break;
            case 2:
                if ($esColor && $esEscalera) { 
                    echo "Escalera de Color" . PHP_EOL; break 2; 
                }
                break;
            case 3:
                if (in_array(4, $valorescontar)) { 
                    echo "Póker" . PHP_EOL; break 2; 
                }
                break;
            case 4:
                if (in_array(3, $valorescontar) && in_array(2, $valorescontar)) { 
                    echo "Full House" . PHP_EOL; break 2; 
                }
                break;
            case 5:
                if ($esColor) { 
                    echo "Color" . PHP_EOL; break 2; 
                }
                break;
            case 6:
                if ($esEscalera) { 
                    echo "Escalera" . PHP_EOL; break 2; 
                }
                break;
            case 7:
                if (in_array(3, $valorescontar)) { 
                    echo "Trío" . PHP_EOL; break 2; 
                }
                break;
            case 8:
                if (count(array_keys($valorescontar, 2)) === 2) { 
                    echo "Dos Pares" . PHP_EOL; break 2; 
                }
                break;
            case 9:
                if (in_array(2, $valorescontar)) { 
                    echo "Par" . PHP_EOL; break 2; 
                }
                break;
            default:
                $valoresInvertidos = array_flip($valoresMap);
                $cartaAlta = $valoresInvertidos[max($valores)];
                echo "Carta Alta: $cartaAlta" . PHP_EOL;
                break 2;
        }
    }
}
$mano = repartirCartas();
mostrarCartas($mano);
evaluarMano($mano);