<?php

function readFruits()
{
    echo "Questão 1\n";

    $fruits = [];

    echo "-- Informe 5 frutas -- \n";

    for ($i = 0; $i < 5; $i++) {
        $fruits[$i] = readline("Informe uma fruta: ");
    }

    return $fruits;
}

function showFruits(array $fruits)
{
    sort($fruits);

    echo "Futras informadas: \n";
    foreach ($fruits as $fruit) {
        echo "- $fruit \n";
    }
}

$fruits = readFruits();
showFruits($fruits);