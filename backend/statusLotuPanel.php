<?php
require "connect.php";
echo "<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css'>";
echo "<link rel='stylesheet' href='../styles/statusLotuPanel.css'>";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['lot_id']) && isset($_POST['new_status'])) {
    $lot_id = $conn->real_escape_string($_POST['lot_id']);
    $new_status = $conn->real_escape_string($_POST['new_status']);
    
    $update_sql = "UPDATE loty SET id_statusuLotu = (SELECT id_statusuLotu FROM statuslotu WHERE status = '$new_status') WHERE id_lotu = '$lot_id'";
    if ($conn->query($update_sql)) {
        echo json_encode(['success' => true, 'message' => 'Status zaktualizowany pomyślnie!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Błąd podczas aktualizacji statusu: ' . $conn->error]);
    }
    exit();
}

$sql = "SELECT loty.numerLotu, loty.kraj1, loty.kraj2, statuslotu.status, loty.id_statusuLotu, loty.id_lotu 
        FROM loty 
        JOIN statuslotu ON loty.id_statusuLotu = statuslotu.id_statusuLotu
        ORDER BY loty.dataWylotu1, loty.czasWylotu1";
$result = $conn->query($sql);

$statuses_sql = "SELECT * FROM statuslotu";
$statuses_result = $conn->query($statuses_sql);
$statuses = [];
while ($row = $statuses_result->fetch_assoc()) {
    $statuses[] = $row;
}
?>
<div class='status-container' id="status-container">
    <table class='status-table'>
        <thead>
            <tr>
                <th>Numer Lotu</th>
                <th>Skąd</th>
                <th>Dokąd</th>
                <th>Status</th>
                <th>Akcje</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['numerLotu']) ?></td>
                    <td><?= htmlspecialchars($row['kraj1']) ?></td>
                    <td><?= htmlspecialchars($row['kraj2']) ?></td>
                    <td class='status-cell status-<?= str_replace(' ', '-', strtolower($row['status'])) ?>'>
                        <?= htmlspecialchars($row['status']) ?>
                    </td>
                    <td class='actions-cell'>
                        <div class='status-dropdown'>
                            <button class='status-btn' data-lot-id="<?= $row['id_lotu'] ?>">
                                Zmień status <i class="fas fa-caret-down"></i>
                            </button>
                            <div class='dropdown-content'>
                                <?php foreach ($statuses as $status): ?>
                                    <?php if ($status['status'] != $row['status']): ?>
                                        <button class='status-option status-<?= str_replace(' ', '-', strtolower($status['status'])) ?>'
                                                data-lot-id="<?= $row['id_lotu'] ?>"
                                                data-new-status="<?= htmlspecialchars($status['status']) ?>">
                                            <?= htmlspecialchars($status['status']) ?>
                                        </button>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php
$conn->close();
?>