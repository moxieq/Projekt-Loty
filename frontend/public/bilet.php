<?php
session_start();

$server = "localhost";
$user = "root";
$pass = "";
$db = "loty";
$conn = new mysqli($server, $user, $pass, $db);

if ($conn->connect_error) {
    die("Błąd połączenia: " . $conn->connect_error);
}
$conn->set_charset("utf8");

$id_lotu = isset($_GET['id_lotu']) ? (int)$_GET['id_lotu'] : 0;

if ($id_lotu <= 0) {
    die("Nieprawidłowy ID lotu.");
}
$stmtLot = $conn->prepare("SELECT * FROM loty WHERE id_lotu = ?");
$stmtLot->bind_param("i", $id_lotu);
$stmtLot->execute();
$resultLot = $stmtLot->get_result();
$lot = $resultLot->fetch_assoc();
$stmtLot->close();

if (!$lot) {
    die("Nie znaleziono lotu o podanym ID.");
}
$id_uzytkownika = isset($_SESSION['id_uzytkownika']) ? $_SESSION['id_uzytkownika'] : 0;
$rezerwacja = null;

if ($id_uzytkownika > 0) {
    $stmtRez = $conn->prepare("SELECT * FROM rezerwacje WHERE id_lotu = ? AND id_uzytkownika = ? ORDER BY id_rezerwacji DESC LIMIT 1");
    $stmtRez->bind_param("ii", $id_lotu, $id_uzytkownika);
    $stmtRez->execute();
    $resultRez = $stmtRez->get_result();
    $rezerwacja = $resultRez->fetch_assoc();
    $stmtRez->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mokhinur's Airlines</title>
    <link rel="website icon" type="png" href="../img/samolot.png">
    <link rel="stylesheet" href="bilet.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
    window.onload = function() {
        alert("Swoje bilety możesz znaleźć w zakładce swojego konta!");
    };
    </script>
</head>
<body>
<div class="ticket-container">
    <div class="ticket-header">
        <h1>Mokhinur's Airlines - Bilet lotniczy</h1>
    </div>
    
    <div class="ticket-details">
        <div class="flight-route">
            <?= htmlspecialchars($lot['miasto1']) ?> (<?= htmlspecialchars($lot['lotniskoWylotu1']) ?>) 
            <i class="bi bi-arrow-right"></i> 
            <?= htmlspecialchars($lot['miasto2']) ?> (<?= htmlspecialchars($lot['lotniskoPrzylotu1']) ?>)
        </div>
        
        <?php if ($rezerwacja): ?>
        <div class="ticket-section">
            <h3>Dane pasażera</h3>
            <div class="ticket-row">
                <span class="ticket-label">Numer rezerwacji:</span>
                <span class="ticket-value"><?= htmlspecialchars($rezerwacja['id_rezerwacji']) ?></span>
            </div>
            <div class="ticket-row">
                <span class="ticket-label">Imię i nazwisko:</span>
                <span class="ticket-value"><?= htmlspecialchars($rezerwacja['imie'] . ' ' . htmlspecialchars($rezerwacja['nazwisko'])) ?></span>
            </div>
            <div class="ticket-row">
                <span class="ticket-label">Data urodzenia:</span>
                <span class="ticket-value"><?= htmlspecialchars($rezerwacja['dataUrodzenia']) ?></span>
            </div>
            <div class="ticket-row">
                <span class="ticket-label">Numer paszportu:</span>
                <span class="ticket-value"><?= htmlspecialchars($rezerwacja['numerPaszportu']) ?></span>
            </div>
            <div class="ticket-row">
                <span class="ticket-label">PESEL:</span>
                <span class="ticket-value"><?= htmlspecialchars($rezerwacja['pesel']) ?></span>
            </div>
            <div class="ticket-row">
                <span class="ticket-label">Telefon:</span>
                <span class="ticket-value"><?= htmlspecialchars($rezerwacja['telefon']) ?></span>
            </div>
            <div class="ticket-row">
                <span class="ticket-label">Email:</span>
                <span class="ticket-value"><?= htmlspecialchars($rezerwacja['email']) ?></span>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="ticket-section">
            <h3>Szczegóły lotu</h3>
            <div class="ticket-row">
                <span class="ticket-label">Numer lotu:</span>
                <span class="ticket-value"><?= htmlspecialchars($lot['numerLotu']) ?></span>
            </div>
            <div class="ticket-row">
                <span class="ticket-label">Numer samolotu:</span>
                <span class="ticket-value"><?= htmlspecialchars($lot['numerSamolotu']) ?></span>
            </div>
            <div class="ticket-row">
                <span class="ticket-label">Odległość:</span>
                <span class="ticket-value"><?= htmlspecialchars($lot['odleglosc']) ?> km</span>
            </div>
            <div class="ticket-row">
                <span class="ticket-label">Czas lotu:</span>
                <span class="ticket-value"><?= htmlspecialchars($lot['czasLotu']) ?></span>
            </div>
        </div>
        
        <div class="ticket-section">
            <h3>Wylot</h3>
            <div class="ticket-row">
                <span class="ticket-label">Data:</span>
                <span class="ticket-value"><?= htmlspecialchars($lot['dataWylotu1']) ?></span>
            </div>
            <div class="ticket-row">
                <span class="ticket-label">Godzina:</span>
                <span class="ticket-value"><?= htmlspecialchars($lot['czasWylotu1']) ?> - <?= htmlspecialchars($lot['czasPrzylotu1']) ?></span>
            </div>
            <div class="ticket-row">
                <span class="ticket-label">Lotnisko:</span>
                <span class="ticket-value"><?= htmlspecialchars($lot['lotniskoWylotu1']) ?></span>
            </div>
            <div class="ticket-row">
                <span class="ticket-label">Miejsce docelowe:</span>
                <span class="ticket-value"><?= htmlspecialchars($lot['lotniskoPrzylotu1']) ?></span>
            </div>
            <div class="ticket-row">
                <span class="ticket-label">Wolne miejsca:</span>
                <span class="ticket-value"><?= htmlspecialchars($lot['wolneMiejsca1']) ?></span>
            </div>
        </div>
        
        <?php if ($rezerwacja && $rezerwacja['strona'] === 'dwie strony'): ?>
        <div class="ticket-section">
            <h3>Powrót</h3>
            <div class="ticket-row">
                <span class="ticket-label">Data:</span>
                <span class="ticket-value"><?= htmlspecialchars($lot['dataWylotu2']) ?></span>
            </div>
            <div class="ticket-row">
                <span class="ticket-label">Godzina:</span>
                <span class="ticket-value"><?= htmlspecialchars($lot['czasWylotu2']) ?> - <?= htmlspecialchars($lot['czasPrzylotu2']) ?></span>
            </div>
            <div class="ticket-row">
                <span class="ticket-label">Lotnisko:</span>
                <span class="ticket-value"><?= htmlspecialchars($lot['lotniskoWylotu2']) ?></span>
            </div>
            <div class="ticket-row">
                <span class="ticket-label">Miejsce docelowe:</span>
                <span class="ticket-value"><?= htmlspecialchars($lot['lotniskoPrzylotu2']) ?></span>
            </div>
            <div class="ticket-row">
                <span class="ticket-label">Wolne miejsca:</span>
                <span class="ticket-value"><?= htmlspecialchars($lot['wolneMiejsca2']) ?></span>
            </div>
        </div>
        <?php endif; ?>
        
        <?php if ($rezerwacja): ?>
        <div class="ticket-section">
            <h3>Szczegóły rezerwacji</h3>
            <div class="ticket-row">
                <span class="ticket-label">Klasa:</span>
                <span class="ticket-value"><?= htmlspecialchars(ucfirst($rezerwacja['klasa'])) ?></span>
            </div>
            <div class="ticket-row">
                <span class="ticket-label">Typ podróży:</span>
                <span class="ticket-value"><?= htmlspecialchars($rezerwacja['strona'] === 'dwie strony' ? 'W obie strony' : 'W jedną stronę') ?></span>
            </div>
            <div class="ticket-row">
                <span class="ticket-label">Data rezerwacji:</span>
                <span class="ticket-value"><?= htmlspecialchars($rezerwacja['dataRezerwacji']) ?></span>
            </div>
            <div class="ticket-row">
                <span class="ticket-label">Cena:</span>
                <span class="ticket-value"><?= number_format($rezerwacja['cena'], 2) ?> PLN</span>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="qr-code">
            <div style="width: 150px; height: 150px; background-color: #eee; margin: 0 auto; display: flex; align-items: center; justify-content: center;">
                <i class="bi bi-qr-code" style="font-size: 3rem;"></i>
            </div>
            <p>Zeskanuj kod QR przy wejściu na pokład</p>
        </div>
        
        <img src="img/samolot.png" id="samolot" alt="Samolot">
    </div>
</div>

<div class="przyciski">
    <button class="btn btn-dark" onclick="window.print()">Drukuj bilet</button>
    <a href="http://localhost:3000/" class="btn btn-outline-dark">Strona główna</a>
</div><br>
</body>
</html>