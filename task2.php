<?php
$data = "молоко:80, хлеб:45, сыр:320, яблоки:150, кофе:540";

$items = explode(",", $data);
$names = [];
$prices = [];

foreach ($items as $item) {
    $pair = explode(":", $item);
    $names[] = trim($pair[0]);
    $prices[] = (int) trim($pair[1]);
}

$total = array_sum($prices);
$expensive = max($prices);
$cheap = min($prices);
$avg = round($total / count($prices));

$expIndex = array_search($expensive, $prices);
$cheapIndex = array_search($cheap, $prices);

function formatPrice($p) {
    return $p . " руб.";
}

echo "Общая сумма: " . formatPrice($total) . "<br>";
echo "Самый дорогой: " . $names[$expIndex] . " — " . formatPrice($expensive) . "<br>";
echo "Самый дешёвый: " . $names[$cheapIndex] . " — " . formatPrice($cheap) . "<br>";
echo "Средняя цена: " . formatPrice($avg) . "<br><br>";

foreach ($names as $i => $n) {
    echo $n . " — " . formatPrice($prices[$i]) . "<br>";
}

echo "<br>";
sort($names);
echo "Список товаров: " . implode(", ", $names) . "<br>";
echo "Дата отчёта: " . date("d.m.Y H:i") . "<br>";
?>