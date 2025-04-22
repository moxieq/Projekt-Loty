<?php
session_start();
require "connect.php";

if (!isset($_SESSION['id_pracownika'])) {
    header("Location: login.php");
    exit();
}

$id_pracownika = $_SESSION['id_pracownika'];

$stmt = $conn->prepare("SELECT imie, nazwisko, email, haslo, dataZatrudnienia FROM pracownicy WHERE id_pracownika = ?");
$stmt->bind_param("i", $id_pracownika);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $email = $row['email'];
    $imie = $row['imie'];
    $nazwisko = $row['nazwisko'];
    $haslo = $row['haslo'];
    $dataZatrudnienia = $row['dataZatrudnienia'];
} else {
    echo "<script>alert('Pracownik nie istnieje!');</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mokhinur's Airlines</title>
    <link rel="website icon" type="png" href="../img/samolot.png">
    <link rel="stylesheet" href="../styles/panelPracownika.css">
    <script src="../scripts/panelPracownika.js"></script>
    <script src="../scripts/wyswietlLoty.js"></script>
    <script src="../scripts/statusLotu.js"></script>
    <script src="../scripts/pytania.js"></script>
    <script src="../scripts/rezerwacja.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN6jIeHz" crossorigin="anonymous"></script>
</head>
<body>
<br><br><br>
<div id="container">
    <div id="left-container">
        <img src="../img/logo.png" alt="Profilowe">
        <h3 id="tekst1">Witamy na pokładzie <?php echo htmlspecialchars($imie); ?>!</h3>
        <h4 id="tekst2" class="mt-3">TWOJE DANE</h4>

        <div class="dane mt-2">
            <p><span class="ok">IMIĘ:</span> <?php echo htmlspecialchars($imie); ?></p>
            <p><span class="ok">NAZWISKO:</span> <?php echo htmlspecialchars($nazwisko); ?></p>
            <p><span class="ok">EMAIL:</span> <?php echo htmlspecialchars($email); ?></p>
            <p><span class="ok">DATA ZATRUDNIENIA:</span> <?php echo htmlspecialchars($dataZatrudnienia); ?></p>
        </div>
        <a href="zmienDanePracownika.php" class="btn btn-outline-dark" style="margin-top: 10px;"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-pencil">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                      <path d="M4 20h4l10.5 -10.5a2.828 2.828 0 1 0 -4 -4l-10.5 10.5v4" />
                    <path d="M13.5 6.5l4 4" /></svg></svg>Zmień dane</a><br>

        <a href="logout.php" class="btn btn-outline-dark" style="margin-top: 15px;">Wyloguj się <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-home-move">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2" />
            <path d="M19 12h2l-9 -9l-9 9h2v7a2 2 0 0 0 2 2h5.5" /><path d="M16 19h6" />
        <path d="M19 16l3 3l-3 3" /></svg></a>
    </div>

<div id="right-container">
  <ul class="nav nav-tabs" id="customTab">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" data-target="wyswietl-loty">LISTA LOTÓW</button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" data-target="dodaj-lot">DODAJ LOT</button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" data-target="status-lotow">STATUS LOTÓW</button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" data-target="rezerwacje">REZERWACJE</button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" data-target="pytania">PYTANIA</button>
    </li>
  </ul>
  <br>
  <div class="tab-content">

  <div class="tab-pane show" id="wyswietl-loty">
    <div id="loty-container"></div>
  </div>

    <div class="tab-pane" id="dodaj-lot">
      <h4>DODAJ LOT</h4>
      <form action="dodajLot.php" method="post">

      <div class="input-group mb-3">
        <span class="pole1" id="basic-addon1"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-number"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 17v-10l7 10v-10" /><path d="M15 17h5" /><path d="M17.5 10m-2.5 0a2.5 3 0 1 0 5 0a2.5 3 0 1 0 -5 0" /></svg></span>
        <input type="text" name="numerLotu" placeholder="Numer lotu*" class="pole2" >
      </div>

      <div class="input-group mb-3">
        <span class="pole1" id="basic-addon1"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-plane"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M16 10h4a2 2 0 0 1 0 4h-4l-4 7h-3l2 -7h-4l-2 2h-3l2 -4l-2 -4h3l2 2h4l-2 -7h3z" /></svg></span>
        <input type="text" name="numerSamolotu" placeholder="Numer samolotu*" class="pole2" >
      </div>

      <div class="input-group mb-3">
        <span class="pole1" id="basic-addon1"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-world-upload"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M21 12a9 9 0 1 0 -9 9" /><path d="M3.6 9h16.8" /><path d="M3.6 15h8.4" /><path d="M11.578 3a17 17 0 0 0 0 18" /><path d="M12.5 3c1.719 2.755 2.5 5.876 2.5 9" /><path d="M18 21v-7m3 3l-3 -3l-3 3" /></svg></span>
        <input type="text" name="kraj1" placeholder="Skąd-kraj*" class="pole2" >
      </div>
      
      <div class="input-group mb-3">
        <span class="pole1" id="basic-addon1"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-map-pin"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 11a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" /><path d="M17.657 16.657l-4.243 4.243a2 2 0 0 1 -2.827 0l-4.244 -4.243a8 8 0 1 1 11.314 0z" /></svg></span>
        <input type="text" name="miasto1" placeholder="Skąd-miasto*" class="pole2" >
      </div>
      
      <div class="input-group mb-3">
        <span class="pole1" id="basic-addon1"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-world-download"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M21 12a9 9 0 1 0 -9 9" /><path d="M3.6 9h16.8" /><path d="M3.6 15h8.4" /><path d="M11.578 3a17 17 0 0 0 0 18" /><path d="M12.5 3c1.719 2.755 2.5 5.876 2.5 9" /><path d="M18 14v7m-3 -3l3 3l3 -3" /></svg></span>
        <input type="text" name="kraj2" placeholder="Dokąd-kraj*" class="pole2" >
      </div>
      
      <div class="input-group mb-3">
        <span class="pole1" id="basic-addon1"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="currentColor"  class="icon icon-tabler icons-tabler-filled icon-tabler-map-pin"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M18.364 4.636a9 9 0 0 1 .203 12.519l-.203 .21l-4.243 4.242a3 3 0 0 1 -4.097 .135l-.144 -.135l-4.244 -4.243a9 9 0 0 1 12.728 -12.728zm-6.364 3.364a3 3 0 1 0 0 6a3 3 0 0 0 0 -6z" /></svg></span>
        <input type="text" name="miasto2" placeholder="Dokąd-miasto*" class="pole2" >
      </div>

      <div class="input-group mb-3">
        <span class="pole1" id="basic-addon1"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-map-pins"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10.828 9.828a4 4 0 1 0 -5.656 0l2.828 2.829l2.828 -2.829z" /><path d="M8 7l0 .01" /><path d="M18.828 17.828a4 4 0 1 0 -5.656 0l2.828 2.829l2.828 -2.829z" /><path d="M16 15l0 .01" /></svg></span>
        <input type="text" name="odleglosc" placeholder="Odległość* (km)" class="pole2" >
      </div>

      <div class="input-group mb-3">
        <span class="pole1" id="basic-addon1"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-building-airport"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3.59 7h8.82a1 1 0 0 1 .902 1.433l-1.44 3a1 1 0 0 1 -.901 .567h-5.942a1 1 0 0 1 -.901 -.567l-1.44 -3a1 1 0 0 1 .901 -1.433" /><path d="M6 7l-.78 -2.342a.5 .5 0 0 1 .473 -.658h4.612a.5 .5 0 0 1 .475 .658l-.78 2.342" /><path d="M8 2v2" /><path d="M6 12v9h4v-9" /><path d="M3 21h18" /><path d="M22 5h-6l-1 -1" /><path d="M18 3l2 2l-2 2" /><path d="M10 17h7a2 2 0 0 1 2 2v2" /></svg></span>
        <input type="text" name="lotniskoWylotu" placeholder="Lotnisko wylotu*" class="pole2" >
      </div>
      
      <div class="input-group mb-3">
        <span class="pole1" id="basic-addon1"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-building-airport"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3.59 7h8.82a1 1 0 0 1 .902 1.433l-1.44 3a1 1 0 0 1 -.901 .567h-5.942a1 1 0 0 1 -.901 -.567l-1.44 -3a1 1 0 0 1 .901 -1.433" /><path d="M6 7l-.78 -2.342a.5 .5 0 0 1 .473 -.658h4.612a.5 .5 0 0 1 .475 .658l-.78 2.342" /><path d="M8 2v2" /><path d="M6 12v9h4v-9" /><path d="M3 21h18" /><path d="M22 5h-6l-1 -1" /><path d="M18 3l2 2l-2 2" /><path d="M10 17h7a2 2 0 0 1 2 2v2" /></svg></span>
        <input type="text" name="lotniskoPrzylotu" placeholder="Lotnisko przylotu*" class="pole2" >
      </div>

      <div class="input-group mb-3">
        <span class="pole1" id="basic-addon1"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-calendar-stats"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M11.795 21h-6.795a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v4" /><path d="M18 14v4h4" /><path d="M18 18m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" /><path d="M15 3v4" /><path d="M7 3v4" /><path d="M3 11h16" /></svg></span>
        <input type="text" name="dataWylotu1" placeholder="Data wylotu 1* (rrrr-mm-dd)" class="pole2" >
      </div>

      <div class="input-group mb-3">
        <span class="pole1" id="basic-addon1"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-calendar-stats"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M11.795 21h-6.795a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v4" /><path d="M18 14v4h4" /><path d="M18 18m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" /><path d="M15 3v4" /><path d="M7 3v4" /><path d="M3 11h16" /></svg></span>
        <input type="text" name="dataWylotu2" placeholder="Data wylotu 2* (rrrr-mm-dd)" class="pole2" >
      </div>
      
      <div class="input-group mb-3">
        <span class="pole1" id="basic-addon1"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-timezone"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M20.884 10.554a9 9 0 1 0 -10.337 10.328" /><path d="M3.6 9h16.8" /><path d="M3.6 15h6.9" /><path d="M11.5 3a17 17 0 0 0 -1.502 14.954" /><path d="M12.5 3a17 17 0 0 1 2.52 7.603" /><path d="M18 18m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" /><path d="M18 16.5v1.5l.5 .5" /></svg></span>
        <input type="text" name="czasWylotu1" placeholder="Czas wylotu 1* (gg:mm)" class="pole2" >
      </div>

      <div class="input-group mb-3">
        <span class="pole1" id="basic-addon1"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-timezone"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M20.884 10.554a9 9 0 1 0 -10.337 10.328" /><path d="M3.6 9h16.8" /><path d="M3.6 15h6.9" /><path d="M11.5 3a17 17 0 0 0 -1.502 14.954" /><path d="M12.5 3a17 17 0 0 1 2.52 7.603" /><path d="M18 18m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" /><path d="M18 16.5v1.5l.5 .5" /></svg></span>
        <input type="text" name="czasPrzylotu1" placeholder="Czas przylotu 1* (gg:mm)" class="pole2" >
      </div>

      <div class="input-group mb-3">
        <span class="pole1" id="basic-addon1"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-timezone"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M20.884 10.554a9 9 0 1 0 -10.337 10.328" /><path d="M3.6 9h16.8" /><path d="M3.6 15h6.9" /><path d="M11.5 3a17 17 0 0 0 -1.502 14.954" /><path d="M12.5 3a17 17 0 0 1 2.52 7.603" /><path d="M18 18m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" /><path d="M18 16.5v1.5l.5 .5" /></svg></span>
        <input type="text" name="czasWylotu2" placeholder="Czas wylotu 2* (gg:mm)" class="pole2" >
      </div>

      <div class="input-group mb-3">
        <span class="pole1" id="basic-addon1"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-timezone"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M20.884 10.554a9 9 0 1 0 -10.337 10.328" /><path d="M3.6 9h16.8" /><path d="M3.6 15h6.9" /><path d="M11.5 3a17 17 0 0 0 -1.502 14.954" /><path d="M12.5 3a17 17 0 0 1 2.52 7.603" /><path d="M18 18m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" /><path d="M18 16.5v1.5l.5 .5" /></svg></span>
        <input type="text" name="czasPrzylotu2" placeholder="Czas przylotu 2* (gg:mm)" class="pole2" >
      </div>

      <div class="input-group mb-3">
        <span class="pole1" id="basic-addon1"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-timezone"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M20.884 10.554a9 9 0 1 0 -10.337 10.328" /><path d="M3.6 9h16.8" /><path d="M3.6 15h6.9" /><path d="M11.5 3a17 17 0 0 0 -1.502 14.954" /><path d="M12.5 3a17 17 0 0 1 2.52 7.603" /><path d="M18 18m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" /><path d="M18 16.5v1.5l.5 .5" /></svg></span>
        <input type="time" name="czasLotu" placeholder="Czas lotu*" class="pole2" >
      </div>

      <div class="input-group mb-3">
        <span class="pole1" id="basic-addon1"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-number"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 17v-10l7 10v-10" /><path d="M15 17h5" /><path d="M17.5 10m-2.5 0a2.5 3 0 1 0 5 0a2.5 3 0 1 0 -5 0" /></svg></span>
        <input type="number" name="id_statusuLotu" placeholder="Numer statusu lotu*" class="pole2" >
      </div>

      <div class="input-group mb-3">
        <span class="pole1" id="basic-addon1"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-armchair"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 11a2 2 0 0 1 2 2v2h10v-2a2 2 0 1 1 4 0v4a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-4a2 2 0 0 1 2 -2z" /><path d="M5 11v-5a3 3 0 0 1 3 -3h8a3 3 0 0 1 3 3v5" /><path d="M6 19v2" /><path d="M18 19v2" /></svg></span>
        <input type="number" name="wolneMiejsca" placeholder="Ilość miejsc*" class="pole2" >
      </div>

      <div class="input-group mb-3">
        <span class="pole1" id="basic-addon1"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-coins"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 14c0 1.657 2.686 3 6 3s6 -1.343 6 -3s-2.686 -3 -6 -3s-6 1.343 -6 3z" /><path d="M9 14v4c0 1.656 2.686 3 6 3s6 -1.344 6 -3v-4" /><path d="M3 6c0 1.072 1.144 2.062 3 2.598s4.144 .536 6 0c1.856 -.536 3 -1.526 3 -2.598c0 -1.072 -1.144 -2.062 -3 -2.598s-4.144 -.536 -6 0c-1.856 .536 -3 1.526 -3 2.598z" /><path d="M3 6v10c0 .888 .772 1.45 2 2" /><path d="M3 11c0 .888 .772 1.45 2 2" /></svg></span>
        <input type="text" name="cenaKlasaEkonomiczna" placeholder="Cena Klasa Ekonomiczna*" class="pole2" >
      </div>
      
      <div class="input-group mb-3">
        <span class="pole1" id="basic-addon1"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-database-dollar"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 6c0 1.657 3.582 3 8 3s8 -1.343 8 -3s-3.582 -3 -8 -3s-8 1.343 -8 3" /><path d="M4 6v6c0 1.657 3.582 3 8 3c.415 0 .822 -.012 1.22 -.035" /><path d="M20 10v-4" /><path d="M4 12v6c0 1.657 3.582 3 8 3c.352 0 .698 -.009 1.037 -.025" /><path d="M21 15h-2.5a1.5 1.5 0 0 0 0 3h1a1.5 1.5 0 0 1 0 3h-2.5" /><path d="M19 21v1m0 -8v1" /></svg></span>
        <input type="text" name="cenaKlasaBiznesowa" placeholder="Cena Klasa Biznesowa*" class="pole2" >
      </div>

      <div class="input-group mb-3">
        <span class="pole1" id="basic-addon1"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-businessplan"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M16 6m-5 0a5 3 0 1 0 10 0a5 3 0 1 0 -10 0" /><path d="M11 6v4c0 1.657 2.239 3 5 3s5 -1.343 5 -3v-4" /><path d="M11 10v4c0 1.657 2.239 3 5 3s5 -1.343 5 -3v-4" /><path d="M11 14v4c0 1.657 2.239 3 5 3s5 -1.343 5 -3v-4" /><path d="M7 9h-2.5a1.5 1.5 0 0 0 0 3h1a1.5 1.5 0 0 1 0 3h-2.5" /><path d="M5 15v1m0 -8v1" /></svg></span>
        <input type="text" name="cenaPierwszaKlasa" placeholder="Cena Pierwsza Klasa*" class="pole2" >
      </div>

      <div class="input-group mb-3">
        <span class="pole1" id="basic-addon1"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-rotate-clockwise"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4.05 11a8 8 0 1 1 .5 4m-.5 5v-5h5" /></svg></span>
        <input type="text" name="cenaJednaStrona" placeholder="Cena jedna strona*" class="pole2" >
      </div>
      
      <div class="input-group mb-3">
        <span class="pole1" id="basic-addon1"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-rotate-clockwise-2"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 4.55a8 8 0 0 1 6 14.9m0 -4.45v5h5" /><path d="M5.63 7.16l0 .01" /><path d="M4.06 11l0 .01" /><path d="M4.63 15.1l0 .01" /><path d="M7.16 18.37l0 .01" /><path d="M11 19.94l0 .01" /></svg></span>
        <input type="text" name="cenaDwieStrony" placeholder="Cena dwie strony*" class="pole2" >
      </div>
      
      <div class="input-group mb-3">
        <span class="pole1" id="basic-addon1"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-photo"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M15 8h.01" /><path d="M3 6a3 3 0 0 1 3 -3h12a3 3 0 0 1 3 3v12a3 3 0 0 1 -3 3h-12a3 3 0 0 1 -3 -3v-12z" /><path d="M3 16l5 -5c.928 -.893 2.072 -.893 3 0l5 5" /><path d="M14 14l1 -1c.928 -.893 2.072 -.893 3 0l3 3" /></svg></span>
        <input type="text" name="imageUrl" placeholder="Link do zdjęcia*" class="pole2" >
      </div>

      <button type="submit" class="btn btn-dark" style="color: white;">Dodaj</button>
      <button type="reset" class="btn btn-outline-light" style="color: white;" onmouseover="this.style.color='black';">Usuń</button>
      </form><br>
    </div>

    <?php
    if (isset($_GET['alert']) && $_GET['alert'] == 'success') {
    echo "<script>alert('Lot został dodany pomyślnie!');</script>";}
    ?>

    <div class="tab-pane" id="status-lotow">
      <h4>STATUSY LOTÓW</h4>
      <div id="status-container"></div>
    </div>

    <div class="tab-pane" id="rezerwacje">
      <h4>REZERWACJE KLIENTÓW</h4>
      <div id="rezerwacja-container"></div>
    </div>

    <div class="tab-pane" id="pytania">
      <h4>PYTANIE OD KLIENTÓW</h4>
      <div id="pytania-container"></div>
    </div>

  </div>
</div>

<?php if (isset($_SESSION['alert'])): ?>
<script>
    alert("<?php echo $_SESSION['alert']; ?>");
</script>
<?php unset($_SESSION['alert']); endif; ?>
</body>
</html>
<?php
$conn->close();
?>