<?php
$server = "localhost";
$user = "root";
$pass = "";
$db = "loty";

$conn = new mysqli($server, $user, $pass, $db);
if ($conn->connect_error) {
    die("Błąd w połączeniu: " . $conn->connect_error);
}

// Pobierz dane lotów z statusami
$query = "SELECT l.*, s.status 
          FROM loty l 
          JOIN statuslotu s ON l.id_statusuLotu = s.id_statusuLotu
          ORDER BY l.dataWylotu1, l.czasWylotu1";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="utf-8" />
    <link rel="icon" href="%PUBLIC_URL%/favicon.ico" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="theme-color" content="#000000" />
    <meta name="description" content="Web site created using create-react-app" />
    <link rel="apple-touch-icon" href="%PUBLIC_URL%/logo192.png" />
    <link rel="manifest" href="%PUBLIC_URL%/manifest.json" />
    <title>Mokhinur's Airlanes - Statusy lotów</title>
    <link rel="website icon" type="png" href="img/samolot.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="statusLotu.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light navbar-transparent">
        <a class="navbar-brand" href="#">MOKHINUR'S AIRLANES 
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-plane">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
            <path d="M16 10h4a2 2 0 0 1 0 4h-4l-4 7h-3l2 -7h-4l-2 2h-3l2 -4l-2 -4h3l2 2h4l-2 -7h3z"/>
          </svg>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#container1" aria-controls="container1" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div id="container1" class="collapse navbar-collapse">
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link" href="http://localhost:4200/"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-search">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/>
                <path d="M21 21l-6 -6"/>
               </svg> SZUKAJ</a>
            </li>  
            <li class="nav-item">
              <a class="nav-link" href="#"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-timezone">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M20.884 10.554a9 9 0 1 0 -10.337 10.328"/>
                <path d="M3.6 9h16.8"/>
                <path d="M3.6 15h6.9"/>
                <path d="M11.5 3a17 17 0 0 0 -1.502 14.954"/>
                <path d="M12.5 3a17 17 0 0 1 2.52 7.603"/>
                <path d="M18 18m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"/>
                <path d="M18 16.5v1.5l.5 .5"/>
              </svg> LAST MINUTE</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-world-cog">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M21 12a9 9 0 1 0 -8.979 9"/>
                <path d="M3.6 9h16.8"/>
                <path d="M3.6 15h8.9"/>
                <path d="M11.5 3a17 17 0 0 0 0 18"/>
                <path d="M12.5 3a16.992 16.992 0 0 1 2.522 10.376"/>
                <path d="M19.001 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/>
                <path d="M19.001 15.5v1.5"/>
                <path d="M19.001 21v1.5"/>
                <path d="M22.032 17.25l-1.299 .75"/>
                <path d="M17.27 20l-1.3 .75"/>
                <path d="M15.97 17.25l1.3 .75"/>
                <path d="M20.733 20l1.3 .75"/>
              </svg> WINTER 2025</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-world-star">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M21 12a9 9 0 1 0 -9.968 8.948"/>
                <path d="M3.6 9h16.8"/>
                <path d="M3.6 15h6.4"/>
                <path d="M11.5 3a17.001 17.001 0 0 0 -1.886 13.802"/>
                <path d="M12.5 3a16.982 16.982 0 0 1 2.549 8.01"/>
                <path d="M17.8 20.817l-2.172 1.138a.392 .392 0 0 1 -.568 -.41l.415 -2.411l-1.757 -1.707a.389 .389 0 0 1 .217 -.665l2.428 -.352l1.086 -2.193a.392 .392 0 0 1 .702 0l1.086 2.193l2.428 .352a.39 .39 0 0 1 .217 .665l-1.757 1.707l.414 2.41a.39 .39 0 0 1 -.567 .411l-2.172 -1.138z"/>
              </svg> OFERTY</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-settings">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M10.325 4.317c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756 .426 1.756 2.924 0 3.35a1.724 1.724 0 0 0 -1.066 2.573c.94 1.543 -.826 3.31 -2.37 2.37a1.724 1.724 0 0 0 -2.572 1.065c-.426 1.756 -2.924 1.756 -3.35 0a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37c1 .608 2.296 .07 2.572 -1.065z" />
                <path d="M9 12a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" /></svg></a>
            </li>
          </ul>
        </div>
      </nav>

<div class="container">
    <h1 class="page-title">
    <svg  xmlns="http://www.w3.org/2000/svg"  width="50"  height="50"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-plane-tilt"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14.5 6.5l3 -2.9a2.05 2.05 0 0 1 2.9 2.9l-2.9 3l2.5 7.5l-2.5 2.55l-3.5 -6.55l-3 3v3l-2 2l-1.5 -4.5l-4.5 -1.5l2 -2h3l3 -3l-6.5 -3.5l2.5 -2.5l7.5 2.5z" /></svg>
    STATUSY LOTÓW
    </h1>
    
    <div class="search-container">
        <div class="input-group mb-3">
            <span class="pole" id="basic-addon1"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-search"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" /><path d="M21 21l-6 -6" /></svg></span>
            <input type="text" placeholder="Wyszukaj lot..." id="searchInput" class="pole2">
        </div>
    </div>
    
    <div class="table-responsive flight-table">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Nr lotu</th>
                    <th>Trasa</th>
                    <th>Data lotu</th>
                    <th>Godziny</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <?php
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
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-4">Brak dostępnych lotów</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
// Zamknij połączenie
$conn->close();
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('searchButton').addEventListener('click', function() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const rows = document.querySelectorAll('.flight-table tbody tr');
        
        rows.forEach(row => {
            const flightNumber = row.querySelector('.flight-number').textContent.toLowerCase();
            const flightRoute = row.querySelector('.flight-route').textContent.toLowerCase();
            
            if (flightNumber.includes(searchTerm) || flightRoute.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
    
    // Wyszukiwanie po naciśnięciu Enter
    document.getElementById('searchInput').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            document.getElementById('searchButton').click();
        }
    });
</script>
</body>
</html>