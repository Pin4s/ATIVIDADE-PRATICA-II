<?php

function areaSquare($side)
{
    return $side * $side;
}

function areaRectangle($base, $height)
{
    return $base * $height;
}

function areaCircle($radius)
{
    return 3.14159 * $radius * $radius;
}

$shape = strtolower(readline("Digite a figura (quadrado, retangulo, circulo): "));

switch ($shape) {
    case "quadrado":
        $side = readline("Digite o lado do quadrado: ");
        $area = areaSquare($side);
        echo "A área do quadrado é: " . round($area, 2) . "\n";
        break;

    case "retangulo":
        $base = readline("Digite a base do retângulo: ");
        $height = readline("Digite a altura do retângulo: ");
        $area = areaRectangle($base, $height);
        echo "A área do retângulo é: " . round($area, 2) . "\n";
        break;

    case "circulo":
        $radius = readline("Digite o raio do círculo: ");
        $area = areaCircle($radius);
        echo "A área do círculo é: " . round($area, 2) . "\n";
        break;

    default:
        echo "Figura inválida! Digite quadrado, retangulo ou circulo.\n";
}
