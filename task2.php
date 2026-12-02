<?php
$fizzCount = 0;
$buzzCount = 0;
$fizzBuzzCount = 0;

for ($i = 1; $i <= 30; $i++) {
    $parity = ($i % 2 == 0) ? "чётное" : "нечётное"; //проверка на четность
                  //и
    if ($i % 3 == 0 && $i % 5 == 0) {
        echo "FizzBuzz ($parity, т.к. $i)<br>";
        $fizzBuzzCount++;
    } elseif ($i % 3 == 0) {
        echo "Fizz ($parity, т.к. $i)<br>";
        $fizzCount++;
    } elseif ($i % 5 == 0) {
        echo "Buzz ($parity, т.к. $i)<br>";
        $buzzCount++;
    } else {
        echo "$i ($parity)<br>";
    }
}

echo "<hr>Всего Fizz: $fizzCount<br>";
echo "Всего Buzz: $buzzCount<br>";
echo "Всего FizzBuzz: $fizzBuzzCount<br>";
?>
