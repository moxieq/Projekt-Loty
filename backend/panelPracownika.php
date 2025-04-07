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
    echo "Błąd: pracownik nie istnieje!";
    exit();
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
    <link rel="website icon" type="png" href="../img/logo.png">
    <link rel="stylesheet" href="../styles/panelPracownika.css">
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
        <button type="submit" class="btn btn-outline-dark"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-pencil">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                      <path d="M4 20h4l10.5 -10.5a2.828 2.828 0 1 0 -4 -4l-10.5 10.5v4" />
                    <path d="M13.5 6.5l4 4" /></svg></svg>Zmień</button>
        <a href="logout.php" class="btn btn-outline-dark">Wyloguj się <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-home-move">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2" />
            <path d="M19 12h2l-9 -9l-9 9h2v7a2 2 0 0 0 2 2h5.5" /><path d="M16 19h6" />
        <path d="M19 16l3 3l-3 3" /></svg></a>
    </div>

    <div id="right-container">

    <ul class="nav nav-tabs" id="myTab" role="tablist">
    <li class="nav-item" role="presentation">
        <a class="nav-link active" id="wyswietl-loty-tab" data-bs-toggle="tab" href="#wyswietl-loty" role="tab" aria-controls="wyswietl-loty" style="color: black;">WYŚWIETL LOTY</a>
    </li>
    <li class="nav-item" role="presentation">
        <a class="nav-link" id="dodaj-lot-tab" data-bs-toggle="tab" href="#dodaj-lot" role="tab" aria-controls="dodaj-lot" style="color: black;">DODAJ LOT</a>
    </li>
    <li class="nav-item" role="presentation">
        <a class="nav-link" id="status-lotow-tab" data-bs-toggle="tab" href="#status-lotow" role="tab" aria-controls="status-lotow" style="color: black;">STATUS LOTÓW</a>
    </li>
    <li class="nav-item" role="presentation">
        <a class="nav-link" id="rezerwacje-tab" data-bs-toggle="tab" href="#rezerwacje" role="tab" aria-controls="rezerwacje" style="color: black;">REZERWACJE</a>
    </li>
    <li class="nav-item" role="presentation">
        <a class="nav-link" id="pytania-tab" data-bs-toggle="tab" href="#pytania" role="tab" aria-controls="pytania" style="color: black;">PYTANIA</a>
    </li>
</ul><br>


        <div class="tab-content" id="myTabContent">
            <div class="tab-pane fade show active" id="wyswietl-loty" role="tabpanel" aria-labelledby="wyswietl-loty-tab">
                <h4>Lista dostępnych lotów</h4>
                <p>Tu będą wyświetlane wszystkie dostępne loty...</p>
            </div>
            <div class="tab-pane fade" id="dodaj-lot" role="tabpanel" aria-labelledby="dodaj-lot-tab">
                <h4>Formularz dodawania lotu</h4>
                <p>Formularz do dodawania nowego lotu...</p>
            </div>
            <div class="tab-pane fade" id="status-lotow" role="tabpanel" aria-labelledby="status-lotow-tab">
                <h4>Sprawdź status lotów</h4>
                <p>Tu sprawdzisz status lotów...</p>
            </div>
            <div class="tab-pane fade" id="rezerwacje" role="tabpanel" aria-labelledby="rezerwacje-tab">
                <h4>Twoje rezerwacje</h4>
                <p>Lista Twoich rezerwacji...</p>
            </div>
            <div class="tab-pane fade" id="pytania" role="tabpanel" aria-labelledby="pytania-tab">
                <h4>Twoje pytania</h4>
                <p>Lista Twoich pytań...</p>
            </div>
        </div>
    </div>
</div>


<script>
const triggerTabList = document.querySelectorAll('#myTab a');
triggerTabList.forEach(triggerEl => {
  const tabTrigger = new bootstrap.Tab(triggerEl);

  triggerEl.addEventListener('click', event => {
    event.preventDefault();
    tabTrigger.show();
  });
});

</script>
</body>
</html>