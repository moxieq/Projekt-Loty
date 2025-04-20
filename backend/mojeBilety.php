<?php
session_start();
require "connect.php";

if (!isset($_SESSION['id_uzytkownika'])) {
    header("Location: login.php");
    exit();
}

$id_uzytkownika = $_SESSION['id_uzytkownika'];

// Pobierz wszystkie rezerwacje użytkownika wraz z danymi lotów
$query = "SELECT r.*, l.* 
          FROM rezerwacje r 
          JOIN loty l ON r.id_lotu = l.id_lotu 
          WHERE r.id_uzytkownika = ? 
          ORDER BY r.dataRezerwacji DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_uzytkownika);
$stmt->execute();
$result = $stmt->get_result();

$rezerwacje = [];
while ($row = $result->fetch_assoc()) {
    $rezerwacje[] = $row;
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mokhinur's Airlines</title>
    <link rel="website icon" type="png" href="../img/samolot.png">
    <link rel="stylesheet" href="../styles/mojeBilety.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN6jIeHz" crossorigin="anonymous"></script>
</head>
<body>
<a href="panelUzytkownika.php" id="wroc" style="color: black;"><svg  xmlns="http://www.w3.org/2000/svg"  width="35"  height="35"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-circle-arrow-left">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M12 21a9 9 0 1 0 0 -18a9 9 0 0 0 0 18" />
                <path d="M8 12l4 4" />
                <path d="M8 12h8" />
            <path d="M12 8l-4 4" /></svg></a>

    <div class="header">
        <h1 style="font-family: Impact, 'fantasy'; letter-spacing: 1px; color: black;">MOJE BILETY LOTNICZE</h1>
    </div>

    <?php if (empty($rezerwacje)): ?>
        <div class="no-tickets">
            <p>Nie masz jeszcze żadnych biletów.</p>
            <a href="http://localhost:3000/" class="btn btn-primary">Zarezerwuj lot</a>
        </div>
    <?php else: ?>
        <?php foreach ($rezerwacje as $rezerwacja): ?>
            <div class="ticket-container">
                <div class="ticket-header">
                    <h1>Mokhinur's Airlines - Bilet lotniczy</h1>
                </div>
                
                <div class="ticket-details">
                    <div class="flight-route">
                        <?= htmlspecialchars($rezerwacja['miasto1']) ?> (<?= htmlspecialchars($rezerwacja['lotniskoWylotu1']) ?>) 
                        <i class="bi bi-arrow-right"></i> 
                        <?= htmlspecialchars($rezerwacja['miasto2']) ?> (<?= htmlspecialchars($rezerwacja['lotniskoPrzylotu1']) ?>)
                    </div>
                    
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
                    
                    <div class="ticket-section">
                        <h3>Szczegóły lotu</h3>
                        <div class="ticket-row">
                            <span class="ticket-label">Numer lotu:</span>
                            <span class="ticket-value"><?= htmlspecialchars($rezerwacja['numerLotu']) ?></span>
                        </div>
                        <div class="ticket-row">
                            <span class="ticket-label">Numer samolotu:</span>
                            <span class="ticket-value"><?= htmlspecialchars($rezerwacja['numerSamolotu']) ?></span>
                        </div>
                        <div class="ticket-row">
                            <span class="ticket-label">Odległość:</span>
                            <span class="ticket-value"><?= htmlspecialchars($rezerwacja['odleglosc']) ?> km</span>
                        </div>
                        <div class="ticket-row">
                            <span class="ticket-label">Czas lotu:</span>
                            <span class="ticket-value"><?= htmlspecialchars($rezerwacja['czasLotu']) ?></span>
                        </div>
                    </div>
                    
                    <div class="ticket-section">
                        <h3>Wylot</h3>
                        <div class="ticket-row">
                            <span class="ticket-label">Data:</span>
                            <span class="ticket-value"><?= htmlspecialchars($rezerwacja['dataWylotu1']) ?></span>
                        </div>
                        <div class="ticket-row">
                            <span class="ticket-label">Godzina:</span>
                            <span class="ticket-value"><?= htmlspecialchars($rezerwacja['czasWylotu1']) ?> - <?= htmlspecialchars($rezerwacja['czasPrzylotu1']) ?></span>
                        </div>
                        <div class="ticket-row">
                            <span class="ticket-label">Lotnisko:</span>
                            <span class="ticket-value"><?= htmlspecialchars($rezerwacja['lotniskoWylotu1']) ?></span>
                        </div>
                        <div class="ticket-row">
                            <span class="ticket-label">Miejsce docelowe:</span>
                            <span class="ticket-value"><?= htmlspecialchars($rezerwacja['lotniskoPrzylotu1']) ?></span>
                        </div>
                        <div class="ticket-row">
                            <span class="ticket-label">Wolne miejsca:</span>
                            <span class="ticket-value"><?= htmlspecialchars($rezerwacja['wolneMiejsca1']) ?></span>
                        </div>
                    </div>
                    
                    <?php if ($rezerwacja['strona'] === 'dwie strony'): ?>
                    <div class="ticket-section">
                        <h3>Powrót</h3>
                        <div class="ticket-row">
                            <span class="ticket-label">Data:</span>
                            <span class="ticket-value"><?= htmlspecialchars($rezerwacja['dataWylotu2']) ?></span>
                        </div>
                        <div class="ticket-row">
                            <span class="ticket-label">Godzina:</span>
                            <span class="ticket-value"><?= htmlspecialchars($rezerwacja['czasWylotu2']) ?> - <?= htmlspecialchars($rezerwacja['czasPrzylotu2']) ?></span>
                        </div>
                        <div class="ticket-row">
                            <span class="ticket-label">Lotnisko:</span>
                            <span class="ticket-value"><?= htmlspecialchars($rezerwacja['lotniskoWylotu2']) ?></span>
                        </div>
                        <div class="ticket-row">
                            <span class="ticket-label">Miejsce docelowe:</span>
                            <span class="ticket-value"><?= htmlspecialchars($rezerwacja['lotniskoPrzylotu2']) ?></span>
                        </div>
                        <div class="ticket-row">
                            <span class="ticket-label">Wolne miejsca:</span>
                            <span class="ticket-value"><?= htmlspecialchars($rezerwacja['wolneMiejsca2']) ?></span>
                        </div>
                    </div>
                    <?php endif; ?>
                    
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
                    
                    <div class="qr-code">
                        <div style="width: 150px; height: 150px; background-color: #eee; margin: 0 auto; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-qr-code" style="font-size: 3rem;"></i>
                        </div>
                        <p>Zeskanuj kod QR przy wejściu na pokład</p>
                    </div>
                    
                    <div class="ticket-actions">
                        <button class="btn btn-dark" onclick="window.print()">Drukuj bilet</button>
                        <a href="anuluj.php?id_lotu=<?= $rezerwacja['id_lotu'] ?>" class="btn btn-outline-dark">Anuluj rezerwacje</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

</body>
</html>