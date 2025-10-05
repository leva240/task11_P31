<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>calculator.php</title>
</head>
<body>
<h1>калькулятор</h1>

<!-- Форма ввода -->
<form action="" method="post">
    <input type="number" name="num1" value="<?php echo isset($_POST['num1']) ? $_POST['num1'] : ''; ?>">
    <select name="operation">
        <option value="+" <?php if(isset($_POST['operation']) && $_POST['operation'] == "+") echo 'selected' ?>>+</option>
        <option value="-" <?php if(isset($_POST['operation']) && $_POST['operation'] == "-") echo 'selected' ?>>-</option>
        <option value="*" <?php if(isset($_POST['operation']) && $_POST['operation'] == "*") echo 'selected' ?>>*</option>
        <option value="/" <?php if(isset($_POST['operation']) && $_POST['operation'] == "/") echo 'selected' ?>>/</option>
    </select>
    <input type="number" name="num2" value="<?php echo isset($_POST['num2']) ? $_POST['num2'] : ''; ?>">
    <button type="submit">Отправить</button>
</form>

<!-- Результат -->
<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    $op = $_POST['operation'];

    switch ($op) {
        case '+':
            $result = $num1 + $num2;
            break;
        case '-':
            $result = $num1 - $num2;
            break;
        case '*':
            $result = $num1 * $num2;
            break;
        case '/':
            if ($num2 != 0) {
                $result = $num1 / $num2;
            } else {
                $result = "Ошибка деления на ноль!";
            }
            break;
        default:
            $result = "Неправильная операция";
    }

    echo "<p>Результат: $result</p>";
}
?>
</body>
</html>
