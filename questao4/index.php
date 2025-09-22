<?php

function readMatrix( $rows = 3,  $cols = 3){
    $matrix = [];
    for ($i = 0; $i < $rows; $i++) {
        for ($j = 0; $j < $cols; $j++) {
            $matrix[$i][$j] = readline("Digite o elemento [$i][$j]: ");
        }
    }
    return $matrix;
}

function sumMatrices($matrix1, $matrix2){
    $rows = count($matrix1);
    $cols = count($matrix1[0]);
    $result = [];

    for ($i = 0; $i < $rows; $i++) {
        for ($j = 0; $j < $cols; $j++) {
            $result[$i][$j] = $matrix1[$i][$j] + $matrix2[$i][$j];
        }
    }

    return $result;
}

function showMatrix($matrix) {
    echo "Matriz resultante:\n";
    foreach ($matrix as $row) {
        foreach ($row as $value) {
            echo $value . " ";
        }
        echo "\n";
    }
}

echo "Preencha a primeira matriz 3x3:\n";
$matrix1 = readMatrix();

echo "Preencha a segunda matriz 3x3:\n";
$matrix2 = readMatrix();

$result = sumMatrices($matrix1, $matrix2);

showMatrix($result);
