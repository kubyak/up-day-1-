<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>Анкета абитуриента</title>
</head>
<body>

<h2>Анкета абитуриента</h2>

<form method="post">
  <p>ФИО: <input type="text" name="name" required></p>
  <p>Возраст: <input type="number" name="age" min="14" required></p>
  <p>Любимый язык программирования:
    <select name="lang">
      <option value="PHP">PHP</option>
      <option value="Python">Python</option>
      <option value="JavaScript">JavaScript</option>
      <option value="C++">C++</option>
    </select>
  </p>
  <p><label><input type="checkbox" name="agree"> Согласен на обработку данных</label></p>
  <button type="submit">Отправить</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') { //принимаем форму
    $errors = [];

    $name = trim($_POST['name'] ?? ''); //трим убирает пробелы по краям
    $age  = (int)($_POST['age'] ?? 0);
    $lang = $_POST['lang'] ?? '';
    $agree = isset($_POST['agree']);

    if ($name === '') {
        $errors[] = 'Поле ФИО не заполнено.';
    }
    if ($age < 14) {
        $errors[] = 'Возраст должен быть не менее 14 лет.';
    }
    if (!$agree) {
        $errors[] = 'Без согласия анкета не принимается.';
    }

    if (!empty($errors)) { //выводим ошибки
        echo '<p style="color:red"><b>Ошибки:</b></p><ul style="color:red">';
        foreach ($errors as $e) {
            echo "<li>$e</li>";
        }
        echo '</ul>';
    } else {
        echo "<h3>Анкета принята!</h3>";
        echo "<p><b>Имя:</b> " . htmlspecialchars($name) . "</p>"; //htmlspecialchars делает опасные символы безопасными
        echo "<p><b>Возраст:</b> " . htmlspecialchars((string)$age) . "</p>";
        echo "<p><b>Любимый язык:</b> " . htmlspecialchars($lang) . "</p>";
        if ($lang === 'PHP') {
            echo "<p><i>Отличный выбор!</i></p>";
        }
    }
}
?>

</body>
</html>
