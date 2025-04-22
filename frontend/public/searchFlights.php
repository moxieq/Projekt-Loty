<?php
$server = "localhost";
$user = "root";
$pass = "";
$db = "loty";

$conn = new mysqli($server, $user, $pass, $db);
if ($conn->connect_error) {
    die("Błąd w połączeniu: " . $conn->connect_error);
}

$searchTerm = isset($_POST['search']) ? $_POST['search'] : '';
$query = "SELECT l.*, s.status 
          FROM loty l 
          JOIN statuslotu s ON l.id_statusuLotu = s.id_statusuLotu
          WHERE l.numerLotu LIKE ? OR l.kraj1 LIKE ? OR l.kraj2 LIKE ? OR l.lotniskoWylotu1 LIKE ? OR l.lotniskoPrzylotu1 LIKE ?
          ORDER BY l.dataWylotu1, l.czasWylotu1";

$stmt = $conn->prepare($query);
$searchParam = "%$searchTerm%";
$stmt->bind_param("sssss", $searchParam, $searchParam, $searchParam, $searchParam, $searchParam);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $statusClass = '';
        switch($row['status']) {
            case 'zaplanowany': $statusClass = 'status-planned'; break;
            case 'opóźniony': $statusClass = 'status-delayed'; break;
            case 'odwołany': $statusClass = 'status-cancelled'; break;
            case 'w powietrzu': $statusClass = 'status-in-air'; break;
            case 'wylądował': $statusClass = 'status-landed'; break;
        }
        ?>
        <tr>
            <td class="flight-number"><?= htmlspecialchars($row['numerLotu']) ?></td>
            <td>
                <div class="flight-route">
                    <?= htmlspecialchars($row['kraj1']) ?> (<?= htmlspecialchars($row['lotniskoWylotu1']) ?>) 
                    <i class="bi bi-arrow-right"></i> 
                    <?= htmlspecialchars($row['kraj2']) ?> (<?= htmlspecialchars($row['lotniskoPrzylotu1']) ?>)
                </div>
            </td>
            <td>
                <?= date('d.m.Y', strtotime($row['dataWylotu1'])) ?>
            </td>
            <td class="time-cell">
                <?= date('H:i', strtotime($row['czasWylotu1'])) ?> - <?= date('H:i', strtotime($row['czasPrzylotu1'])) ?>
            </td>
            <td>
                <span class="status-badge <?= $statusClass ?>">
                    <?= htmlspecialchars($row['status']) ?>
                </span>
            </td>
        </tr>
        <?php
    }
} else {
    ?>
    <tr>
        <td colspan="6" class="text-center py-4">Brak lotów spełniających kryteria wyszukiwania</td>
    </tr>
    <?php
}
$stmt->close();
$conn->close();
?>