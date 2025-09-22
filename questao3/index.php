<?php
$products = [
    ["name" => "Arroz", "quantity" => 2, "unit_price" => 15.50],
    ["name" => "Feijão", "quantity" => 1, "unit_price" => 8.75],
    ["name" => "Macarrão", "quantity" => 3, "unit_price" => 4.30],
    ["name" => "Óleo", "quantity" => 5, "unit_price" => 7.90]
];

function calculateTotalValue(array $products)
{
    $totalValue = 0;
    foreach ($products as $product) {
        $totalValue += $product["quantity"] * $product["unit_price"];
    }
    return $totalValue;
}

function showInTableValues(array $products)
{
    printf("%-10s %-10s %-15s %-10s\n", "Produto", "Quantidade", "Preço Unitário", "Total");
    echo str_repeat("-", 50) . "\n";

    foreach ($products as $product) {
        $total = $product['quantity'] * $product['unit_price'];
        printf(
            "%-10s %-10d %-15.2f %-10.2f\n",
            $product['name'],
            $product['quantity'],
            $product['unit_price'],
            $total
        );
    }
}

$totalValue = calculateTotalValue($products);
showInTableValues($products);
echo "Valor total da compra: R$ " . number_format($totalValue, 2) . "\n";
