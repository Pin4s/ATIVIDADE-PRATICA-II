<?php
function readNumber()
{
    echo "Questão 2\n";

    $numbers = [];

    echo "-- Informe 10 números -- \n";

    for ($i = 0; $i < 10; $i++) {
        $numbers[$i] = (int)readline("Informe um número: ");
    }

    return $numbers;
}

function sortEvenAndOddNumbers(array $numbers)
{
    $evenNumbers = [];
    $oddNumbers = [];


    foreach ($numbers as $number) {
        if ($number % 2 === 0) {
            $evenNumbers[] = $number;
        } else {
            $oddNumbers[] = $number;
        }
    }

    $oddAndEvenNumbers = [$evenNumbers, $oddNumbers];
    return $oddAndEvenNumbers;
}

function showNumbers(array $oddAndEvenNumbers)
{
    [$evenNumbers, $oddNumbers] = $oddAndEvenNumbers;

    echo "Números pares: \n";
    foreach ($evenNumbers as $evenNumber) {
        echo "- $evenNumber \n";
    }

    echo "Números ímpares: \n";
    foreach ($oddNumbers as $oddNumber) {
        echo "- $oddNumber \n";
    }
}

$numbers = readNumber();
$oddAndEvenNumbers = sortEvenAndOddNumbers($numbers);
showNumbers($oddAndEvenNumbers);
