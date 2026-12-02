<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>Таблица умножения</title>
</head>
<body>

<h2>Генератор таблицы умножения</h2>

<form method="get">
  <label>Выберите число:
    <select name="n">
      <?php for ($i = 2; $i <= 9; $i++): ?>//от 2 до 9
        <option value="<?= $i ?>"><?= $i ?></option>
      <?php endfor; ?>
    </select>
  </label>
  <button type="submit">Показать</button>
</form>

<?php
if (isset($_GET['n'])) {
    $n = (int)$_GET['n'];//проверка выбрали ли число
    echo "<h3>Таблица умножения на $n</h3>";
    echo '<table border="1" cellpadding="8">';
    for ($i = 1; $i <= 10; $i++) {//умножение
        $res = $n * $i;
        $bg = ($res % 2 == 0) ? ' style="background:#ffe9d2"' : '';//если рез честный то фон оранжевый
        echo "<tr$bg><td>$n × $i</td><td>$res</td></tr>";
    }
    echo '</table>';
} else {
    echo "<p>Выберите число и нажмите «Показать».</p>";
}
?>

</body>
</html>
