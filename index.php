<?php
include 'db_connect.php';
include 'header.php';

$result = $mysqli->query("SELECT * FROM vehicles ORDER BY created_at DESC");

echo "<h2>Каталог автопарку</h2>";
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>ID</th><th>Модель</th><th>Виробник</th><th>Рік</th><th>Номер</th><th>Дії</th></tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>".$row['id']."</td>";
    echo "<td>".$row['model']."</td>";
    echo "<td>".$row['manufacturer']."</td>";
    echo "<td>".$row['year']."</td>";
    echo "<td>".$row['registration_number']."</td>";
    echo "<td>
            <a href='edit_vehicle.php?id=".$row['id']."'>Редагувати</a> | 
            <a href='delete_vehicle.php?id=".$row['id']."' onclick='return confirm(\"Видалити цей запис?\")'>Видалити</a>
          </td>";
    echo "</tr>";
}

echo "</table>";

$mysqli->close();
include 'footer.php';
?>
