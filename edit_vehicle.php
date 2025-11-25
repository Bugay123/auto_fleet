<?php
include 'db_connect.php';
include 'header.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "Невірний ID";
    exit;
}

$stmt = $mysqli->prepare("SELECT * FROM vehicles WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$vehicle = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $model = $_POST['model'];
    $manufacturer = $_POST['manufacturer'];
    $year = $_POST['year'];
    $registration_number = $_POST['registration_number'];

    $update = $mysqli->prepare("UPDATE vehicles SET model=?, manufacturer=?, year=?, registration_number=? WHERE id=?");
    $update->bind_param("ssisi", $model, $manufacturer, $year, $registration_number, $id);
    if ($update->execute()) {
        echo "<p style='color:green'>Авто оновлено успішно!</p>";
    } else {
        echo "<p style='color:red'>Помилка: ".$update->error."</p>";
    }
}

?>

<h2>Редагувати авто</h2>
<form action="" method="POST">
    Модель: <input type="text" name="model" value="<?php echo $vehicle['model']; ?>" required><br><br>
    Виробник: <input type="text" name="manufacturer" value="<?php echo $vehicle['manufacturer']; ?>" required><br><br>
    Рік випуску: <input type="number" name="year" value="<?php echo $vehicle['year']; ?>" required><br><br>
    Державний номер: <input type="text" name="registration_number" value="<?php echo $vehicle['registration_number']; ?>" required><br><br>
    <input type="submit" value="Оновити">
</form>

<?php include 'footer.php'; ?>
