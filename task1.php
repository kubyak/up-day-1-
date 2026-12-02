<?php
$rub = 15000;
$usdRate = 92.5;
$eurRate = 99.8;
$commission = 0.02;

$usdRaw = $rub / $usdRate; //без комиссии
$eurRaw = $rub / $eurRate;

$usd = $usdRaw - $usdRaw * $commission; //с комиссией
$eur = $eurRaw - $eurRaw * $commission;

echo "$rub руб. = " . round($usd, 2) . " долларов (с учётом комиссии 2%)<br>"; 
echo "$rub руб. = " . round($eur, 2) . " евро (с учётом комиссии 2%)<br>";

if ($usd < 100) {
    echo "<b>Сумма слишком мала для обмена.</b>";
} else {
    echo "Обмен долларов доступен.<br>";
}
//Тест
$smallRub = 8000;
$smallUsd = ($smallRub / $usdRate) * (1 - $commission);
echo "Тест: $smallRub руб. = " . round($smallUsd, 2) . " долл. → ";
echo ($smallUsd < 100) ? "Сумма слишком мала для обмена.<br>" : "OK<br>";
?>
