<?php

function celsiusToFahrenheit($celsius) {
    return ($celsius * 9 / 5) + 32;
}

function fahrenheitToCelsius($fahrenheit) {
    return ($fahrenheit - 32) * 5 / 9;
}

$temperature = readline("Digite a temperatura: ");
$scale = readline("Digite a escala de origem (C para Celsius, F para Fahrenheit): ");

if (strtoupper($scale) === "C") {
    $converted = celsiusToFahrenheit($temperature);
    echo $temperature . "°C equivalem a " . round($converted, 2) . "°F\n";
} elseif (strtoupper($scale) === "F") {
    $converted = fahrenheitToCelsius($temperature);
    echo $temperature . "°F equivalem a " . round($converted, 2) . "°C\n";
} else {
    echo "Escala inválida! Digite C ou F.\n";
}
