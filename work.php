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
    <input type="number" name="num1" value="<?php echo htmlspecialchars($_POST['num1'] ?? $_GET['num1'] ?? '', ENT_QUOTES); ?>">
    <select name="operation">
        <option value="+" <?php echo (($_POST['operation'] ?? $_GET['operation'] ?? '') === '+') ? 'selected' : ''; ?>>+</option>
        <option value="-" <?php echo (($_POST['operation'] ?? $_GET['operation'] ?? '') === '-') ? 'selected' : ''; ?>>-</option>
        <option value="*" <?php echo (($_POST['operation'] ?? $_GET['operation'] ?? '') === '*') ? 'selected' : ''; ?>>*</option>
        <option value="/" <?php echo (($_POST['operation'] ?? $_GET['operation'] ?? '') === '/') ? 'selected' : ''; ?>>/</option>
    </select>
    <input type="number" name="num2" value="<?php echo htmlspecialchars($_POST['num2'] ?? $_GET['num2'] ?? '', ENT_QUOTES); ?>">
    <button type="submit">Посчитать</button>
</form>

<!-- Результат -->
<?php
$num1 = $_POST['num1'] ?? $_GET['num1'] ?? null;
$num2 = $_POST['num2'] ?? $_GET['num2'] ?? null;
$op = $_POST['operation'] ?? $_GET['operation'] ?? null;

if ($num1 !== null && $num2 !== null && $op !== null) {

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

    echo "<p>Результат: " . htmlspecialchars($result, ENT_QUOTES) . "</p>";
}
?>
</body>
</html>
