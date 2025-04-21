<?php
session_start();
require "connect.php";

if (!isset($_SESSION['id_uzytkownika'])) {
    header("Location: login.php");
    exit();
}
if (!isset($_GET['id_rezerwacji'])) {
    header("Location: mojeBilety.php");
    exit();
}

$id_rezerwacji = $_GET['id_rezerwacji'];
$id_uzytkownika = $_SESSION['id_uzytkownika'];

$query = "SELECT r.*, l.* 
          FROM rezerwacje r 
          JOIN loty l ON r.id_lotu = l.id_lotu 
          WHERE r.id_rezerwacji = ? AND r.id_uzytkownika = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $id_rezerwacji, $id_uzytkownika);
$stmt->execute();
$result = $stmt->get_result();
$rezerwacja = $result->fetch_assoc();
$stmt->close();

if (!$rezerwacja) {
    header("Location: mojeBilety.php");
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $zwroc_miejsca1 = isset($_POST['zwroc_miejsca1']) ? 1 : 0;
    $zwroc_miejsca2 = isset($_POST['zwroc_miejsca2']) ? 1 : 0;
    
    $conn->begin_transaction();
    
    try {
        if ($zwroc_miejsca1 || $zwroc_miejsca2) {
            $update_query = "UPDATE loty SET ";
            $params = array();
            $types = "";
            
            if ($zwroc_miejsca1) {
                $update_query .= "wolneMiejsca1 = wolneMiejsca1 + 1";
                $params[] = $rezerwacja['id_lotu'];
                $types .= "i";
            }
            
            if ($zwroc_miejsca2) {
                if ($zwroc_miejsca1) {
                    $update_query .= ", ";
                }
                $update_query .= "wolneMiejsca2 = wolneMiejsca2 + 1";
                $params[] = $rezerwacja['id_lotu'];
                $types .= "i";
            }
            
            $update_query .= " WHERE id_lotu = ?";
            
            $stmt = $conn->prepare($update_query);
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            $stmt->close();
        }
        
        $delete_query = "DELETE FROM rezerwacje WHERE id_rezerwacji = ?";
        $stmt = $conn->prepare($delete_query);
        $stmt->bind_param("i", $id_rezerwacji);
        $stmt->execute();
        $stmt->close();
        
        $conn->commit();
        
        header("Location: mojeBilety.php?success=1");
        exit();
    } catch (Exception $e) {
        $conn->rollback();
        header("Location: mojeBilety.php?error=1");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anuluj rezerwację - Mokhinur's Airlines</title>
    <link rel="website icon" type="png" href="../img/samolot.png">
    <link rel="stylesheet" href="../styles/anuluj.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">

    <a href="mojeBilety.php" id="wroc"><svg  xmlns="http://www.w3.org/2000/svg"  width="35"  height="35"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-circle-arrow-left"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 21a9 9 0 1 0 0 -18a9 9 0 0 0 0 18" /><path d="M8 12l4 4" /><path d="M8 12h8" /><path d="M12 8l-4 4" /></svg></a>

            <div class="card-header">
                <h2><svg  xmlns="http://www.w3.org/2000/svg"  width="35"  height="35"  viewBox="0 0 24 24"  fill="currentColor"  class="icon icon-tabler icons-tabler-filled icon-tabler-xbox-x"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 2c5.523 0 10 4.477 10 10s-4.477 10 -10 10s-10 -4.477 -10 -10s4.477 -10 10 -10m3.6 5.2a1 1 0 0 0 -1.4 .2l-2.2 2.933l-2.2 -2.933a1 1 0 1 0 -1.6 1.2l2.55 3.4l-2.55 3.4a1 1 0 1 0 1.6 1.2l2.2 -2.933l2.2 2.933a1 1 0 0 0 1.6 -1.2l-2.55 -3.4l2.55 -3.4a1 1 0 0 0 -.2 -1.4" /></svg>ANULUJ REZERWACJĘ</h2>
            </div><br>
            <div class="card-body">
                <p>Czy na pewno chcesz anulować rezerwację nr <strong><?= htmlspecialchars($rezerwacja['id_rezerwacji']) ?></strong>?</p>
                
                <form method="POST">
                    <?php if ($rezerwacja['strona'] === 'dwie strony'): ?>
                        <div class="mb-3">
                            <label class="form-label">Wybierz które miejsca chcesz zwrócić:</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="zwroc_miejsca1" id="zwroc_miejsca1" checked>
                                <label class="form-check-label" for="zwroc_miejsca1">
                                    Lot w jedną stronę (<?= htmlspecialchars($rezerwacja['miasto1']) ?> → <?= htmlspecialchars($rezerwacja['miasto2']) ?>)
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="zwroc_miejsca2" id="zwroc_miejsca2" checked>
                                <label class="form-check-label" for="zwroc_miejsca2">
                                    Lot powrotny (<?= htmlspecialchars($rezerwacja['miasto2']) ?> → <?= htmlspecialchars($rezerwacja['miasto1']) ?>)
                                </label>
                            </div>
                        </div>
                    <?php else: ?>
                        <input type="hidden" name="zwroc_miejsca1" value="1">
                        <p>Rezerwacja dotyczy tylko lotu w jedną stronę (<?= htmlspecialchars($rezerwacja['miasto1']) ?> → <?= htmlspecialchars($rezerwacja['miasto2']) ?>)</p>
                    <?php endif; ?>
                    
                    <div class="mt-5">
                        <button type="submit" class="btn btn-dark">Potwierdź anulowanie</button>
                    </div>
                </form>
            </div>
        </div>
</body>
</html>