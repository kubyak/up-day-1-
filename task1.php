<?php
$login = "petrov";

$part1 = mb_strtoupper(mb_substr($login, 0, 3)); //берем 3 первые буквы и делаем их заглавными
$part2 = rand(100, 999);
$symbols = ["!", "#", "$", "%"];
$part3 = $symbols[rand(0, count($symbols) - 1)]; // берем случайный символ

$password = $part1 . $part2 . $part3;

echo "Пароль: $password<br>";
echo "Длина: " . mb_strlen($password) . " символов<br>";

if (mb_strlen($password) < 8) {
    $need = 8 - mb_strlen($password);
    $password .= str_repeat("!", $need);//если длины не хватает,то добавляет нужное количество символов
}

echo "Итоговый пароль: $password<br>";
echo "Длина итогового: " . mb_strlen($password) . "<br>";

$masked = mb_substr($password, 0, 2) . str_repeat("*", mb_strlen($password) - 2);//берем первые 2 символа,добавляем звездочки длина-2
echo "Замаскировано: $masked<br>";
?>
