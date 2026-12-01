<?php
$login = "petrov";

$part1 = mb_strtoupper(mb_substr($login, 0, 3));
$part2 = rand(100, 999);
$symbols = ["!", "#", "$", "%"];
$part3 = $symbols[rand(0, count($symbols) - 1)];

$password = $part1 . $part2 . $part3;

echo "Пароль: $password<br>";
echo "Длина: " . mb_strlen($password) . " символов<br>";

if (mb_strlen($password) < 8) {
    $need = 8 - mb_strlen($password);
    $password .= str_repeat("!", $need);
}

echo "Итоговый пароль: $password<br>";
echo "Длина итогового: " . mb_strlen($password) . "<br>";

$masked = mb_substr($password, 0, 2) . str_repeat("*", mb_strlen($password) - 2);
echo "Замаскировано: $masked<br>";
?>