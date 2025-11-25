<?php
include 'db_connect.php';
include 'header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $model = $_POST['model'];
    $manufacturer = $_POST['manufacturer'];
    $year = $_POST['year'];
    $registration_number = $_POST['registration_number'];

    if (!empty($model) && !empty($manufacturer) && !empty($year) && !empty($registration_number)) {
        $stmt = $mysqli->prepare("INSERT INTO vehicles (model, manufacturer, year, registration_number) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssis", $model, $manufacturer, $year, $registration_number);

        if ($stmt->execute()) {
            echo "<p style='color:green'>Авто успішно додано!</p>";
        } else {
            echo "<p style='color:red'>Помилка: ".$stmt->error."</p>";
        }

        $stmt->close();
    } else {
        echo "<p style='color:red'>Всі поля обов'язкові для заповнення.</p>";
    }
}
?>

<h2>Додати авто</h2>
<form action="" method="POST">
    Модель: <input type="text" name="model" required><br><br>
    Виробник: <input type="text" name="manufacturer" required><br><br>
    Рік випуску: <input type="number" name="year" required><br><br>
    Державний номер: <input type="text" name="registration_number" required><br><br>
    <input type="submit" value="Додати авто">
</form>

<?php include 'footer.php'; ?>
