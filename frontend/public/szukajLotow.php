<?php
$server = "localhost";
$user = "root";
$pass = "";
$db = "loty";

$conn = new mysqli($server, $user, $pass, $db);
if ($conn->connect_error) {
    die("Błąd w połączeniu: " . $conn->connect_error);
}
$conn->set_charset("utf8");

$skad = $_POST['skad'] ?? '';
$gdzie = $_POST['gdzie'] ?? '';
$odkiedy = $_POST['odkiedy'] ?? '';
$dokiedy = $_POST['dokiedy'] ?? '';

$sql = "SELECT * FROM loty WHERE 
  (
    lotniskoWylotu1 LIKE ? OR 
    miasto1 LIKE ? OR 
    kraj1 LIKE ?
  ) AND (
    lotniskoPrzylotu1 LIKE ? OR 
    miasto2 LIKE ? OR 
    kraj2 LIKE ?
  ) AND (wolneMiejsca1 > 0 OR wolneMiejsca2 > 0)";

$params = [];
$types = "ssssss";
$skadParam = "%$skad%";
$gdzieParam = "%$gdzie%";

$params[] = &$skadParam; // lotniskoWylotu1
$params[] = &$skadParam; // miasto1
$params[] = &$skadParam; // kraj1
$params[] = &$gdzieParam; // lotniskoPrzylotu1
$params[] = &$gdzieParam; // miasto2
$params[] = &$gdzieParam; // kraj2

if (!empty($odkiedy) && !empty($dokiedy)) {
    $sql .= " AND dataWylotu1 BETWEEN ? AND ?";
    $types .= "ss";
    $params[] = &$odkiedy;
    $params[] = &$dokiedy;
}
$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mokhinur's Airlines</title>
    <link rel="website icon" type="png" href="../img/samolot.png">
    <link rel="stylesheet" href="szukajLotow.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <style>
      .card {
  background: rgba(255, 255, 255, 0.3);
  backdrop-filter: blur(10px);
  -webkit-backdrop-filter: blur(10px); 
  border-radius: 20px;
  padding: 20px;
  margin: 1.5rem auto;
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
  transition: all 0.3s ease;
  display: flex;
  flex-direction: row; 
  max-width: 1200px !important;
  width: 100%;
  max-width: 1200px;
  height: auto;
  align-items: center;
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat; 
}
    </style>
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
      </nav><br>

      <div class="container">
    <h1 style="font-family: Impact, 'fantasy'; letter-spacing: 1px; text-align: center;">ZNALEZIONE LOTY</h1>
    <div class="row">
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
              <div class="container">
    <div class="">
        <div class="card" data-country="polska">
            <div class="card-body">
                <h3 class="card-title"><?= $row['kraj1'] ?> (<?= $row['miasto1'] ?>) → <?= $row['kraj2'] ?> (<?= $row['miasto2'] ?>)</h3>
                <p class="card-text">
                    <strong>Lotnisko:</strong> <?= $row['lotniskoWylotu1'] ?> → <?= $row['lotniskoPrzylotu1'] ?><br>
                    <strong>Data:</strong> <?= $row['dataWylotu1'] ?> | Godzina: <?= $row['czasWylotu1'] ?><br>
                    <strong>Czas lotu:</strong> <?= $row['czasLotu'] ?><br><br>
                    <strong>Cena</strong> (Jedna Strona): <?= $row['cenaJednaStrona'] ?> zł |
                    <strong>Cena</strong> (Dwie Strony): <?= $row['cenaDwieStrony'] ?> zł<br><br>
                    <strong>Cena</strong> (Klasa Ekonomiczna): <?= $row['cenaKlasaEkonomiczna'] ?> zł<br>
                    <strong>Cena</strong> (Klasa Biznesowa): <?= $row['cenaKlasaBiznesowa'] ?> zł<br>
                    <strong>Cena</strong> (Pierwsza Klasa): <?= $row['cenaPierwszaKlasa'] ?> zł<br><br>
                </p>
                <a href="rezerwuj.php?id_lotu=<?= $row['id_lotu'] ?>" target="_blank" class="btn btn-outline-dark">Zarezerwuj</a>
            </div>
        </div>
    </div>
</div>
            <?php endwhile; ?>
        <?php else: ?>
            <script>
                alert("Nie znaleźliśmy lotów spełniających Twoje kryteria!");
            </script>
            <div class="empty-message">
                <h4>Zobacz inne oferty</h4>
            </div>
            <?php
            $otherSql = "SELECT * FROM loty ORDER BY RAND() LIMIT 3";
            $otherResult = $conn->query($otherSql);
            while ($row = $otherResult->fetch_assoc()):
            ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card glass">
                        <img src="<?= htmlspecialchars($row['imageUrl']) ?>" class="card-img-top lot-image" alt="Samolot">
                        <div class="card-body">
                        <h3 class="card-title"><?= $row['kraj1'] ?> (<?= $row['miasto1'] ?>) → <?= $row['kraj2'] ?> (<?= $row['miasto2'] ?>)</h3>
                <p class="card-text">
                    <strong>Lotnisko:</strong> <?= $row['lotniskoWylotu1'] ?> → <?= $row['lotniskoPrzylotu1'] ?><br>
                    <strong>Data:</strong> <?= $row['dataWylotu1'] ?> | Godzina: <?= $row['czasWylotu1'] ?><br>
                    <strong>Czas lotu:</strong> <?= $row['czasLotu'] ?><br><br>
                    <strong>Cena</strong> (Jedna Strona): <?= $row['cenaJednaStrona'] ?> zł |
                    <strong>Cena</strong> (Dwie Strony): <?= $row['cenaDwieStrony'] ?> zł<br><br>
                    <strong>Cena</strong> (Klasa Ekonomiczna): <?= $row['cenaKlasaEkonomiczna'] ?> zł<br>
                    <strong>Cena</strong> (Klasa Biznesowa): <?= $row['cenaKlasaBiznesowa'] ?> zł<br>
                    <strong>Cena</strong> (Pierwsza Klasa): <?= $row['cenaPierwszaKlasa'] ?> zł<br><br>
                </p>
                <a href="rezerwuj.php?id_lotu=<?= $row['id_lotu'] ?>" target="_blank" class="btn btn-outline-dark">Zarezerwuj</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
<?php
$stmt->close();
$conn->close();
?>