<?php
require "connect.php";
echo "<link rel='stylesheet' href='../styles/statusLotu.css'>";

$sql = "SELECT loty.numerLotu, loty.kraj1, loty.kraj2, statuslotu.status, loty.id_statusuLotu, loty.id_lotu 
        FROM loty 
        JOIN statuslotu ON loty.id_statusuLotu = statuslotu.id_statusuLotu;";
$result = $conn->query($sql);

echo "<div class='status-container'>";
echo "<table class='status-table'>";
echo "<thead><tr><th>Numer Lotu</th><th>Skąd</th><th>Dokąd</th><th>Status</th></tr></thead>";
echo "<tbody>";

while ($row = $result->fetch_array()) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($row['numerLotu']) . "</td>";
    echo "<td>" . htmlspecialchars($row['kraj1']) . "</td>";
    echo "<td>" . htmlspecialchars($row['kraj2']) . "</td>";
    echo "<td class='status-cell' data-lot-id='{$row['id_lotu']}'>" . htmlspecialchars($row['status']) . "</td>";
    echo "</tr>";
}

echo "</tbody></table>";
echo "</div>";
$conn->close();
?>