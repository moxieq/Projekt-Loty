<?php
session_start();  // Rozpocznij sesję

$server = "localhost";
$user = "root";
$pass = "";
$db = "loty";

$conn = new mysqli($server, $user, $pass, $db);
if ($conn->connect_error) {
    die("Błąd w połączeniu: " . $conn->connect_error);
}
$conn->set_charset("utf8");

$id_lotu = $_GET['id_lotu'] ?? null;
if (!$id_lotu) {
    echo "Brak id_lotu w URL.";
}

$lot = null;
$error = null;

if ($id_lotu) {
    $sql = "SELECT * FROM loty WHERE id_lotu = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_lotu);
    $stmt->execute();
    $result = $stmt->get_result();
    $lot = $result->fetch_assoc();
    if (!$lot) {
        $error = "Nie znaleziono lotu o podanym ID.";
    }
}

// Przetwarzanie pierwszego formularza
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['liczba_biletow'])) {
    // Zapisz wybrane wartości w sesji
    $_SESSION['klasa'] = $_POST['klasa'];
    $_SESSION['typ_podrozy'] = $_POST['typ_podrozy'];
    
    $ilosc = (int) $_POST['liczba_biletow'];
    if ($ilosc < 1 || $ilosc > $lot['wolneMiejsca1']) {
        echo "<script>alert('Nieprawidłowa liczba biletów. Dostępne miejsca: {$lot['wolneMiejsca1']}.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mokhinur's Airlines</title>
    <link rel="website icon" type="png" href="../img/logo.png">
    <link rel="stylesheet" href="rezerwuj.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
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

      <?php if ($lot): ?>
    <div class="container my-5">

        <?php if ($error): ?>
            <script>
                alert("<?= $error ?>");
            </script>
        <?php endif; ?>

        <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['liczba_biletow'])): 
            $ilosc = (int) $_POST['liczba_biletow'];
            if ($ilosc < 1 || $ilosc > $lot['wolneMiejsca1']): ?>
                <script>
                    alert("Nieprawidłowa liczba biletów. Dostępne miejsca: <?= $lot['wolneMiejsca1'] ?>.");
                </script>
            <?php else: ?>
                <h2 style="font-family: Impact, 'fantasy'; letter-spacing: 1px; text-align: center;">WPROWADŹ DANE PASAŻERÓW</h2>
                <form method="POST" action="potwierdz.php">
                <input type="hidden" name="id_lotu" value="<?= $lot['id_lotu'] ?>">
    <input type="hidden" name="liczba_biletow" value="<?= $ilosc ?>">
    <input type="hidden" name="klasa" value="<?= $_SESSION['klasa'] ?>">
    <input type="hidden" name="typ_podrozy" value="<?= $_SESSION['typ_podrozy'] ?>">
                    <?php for ($i = 1; $i <= $ilosc; $i++): ?>
                        <div class="card p-3 mb-3" id="tak">
                            <h5 style="font-family: Impact, 'fantasy'; letter-spacing: 1px;">PASAŻER <?= $i ?>:</h5>

                    <div class="input-group mb-3">
                      <span class="pole1" id="basic-addon1"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-signature"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 17c3.333 -3.333 5 -6 5 -8c0 -3 -1 -3 -2 -3s-2.032 1.085 -2 3c.034 2.048 1.658 4.877 2.5 6c1.5 2 2.5 2.5 3.5 1l2 -3c.333 2.667 1.333 4 3 4c.53 0 2.639 -2 3 -2c.517 0 1.517 .667 3 2" /></svg></span>
                      <input type="text" name="imie[]" placeholder="Imię*" class="pole4">
                      <span class="pole1" id="basic-addon1" style="margin-left: 10px;"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-signature"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 17c3.333 -3.333 5 -6 5 -8c0 -3 -1 -3 -2 -3s-2.032 1.085 -2 3c.034 2.048 1.658 4.877 2.5 6c1.5 2 2.5 2.5 3.5 1l2 -3c.333 2.667 1.333 4 3 4c.53 0 2.639 -2 3 -2c.517 0 1.517 .667 3 2" /></svg></span>
                      <input type="text" name="nazwisko[]" placeholder="Nazwisko*" class="pole4">
                    </div>

                    <div class="input-group mb-3">
                      <span class="pole1" id="basic-addon1"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-calendar-check"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M11.5 21h-5.5a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v6" /><path d="M16 3v4" /><path d="M8 3v4" /><path d="M4 11h16" /><path d="M15 19l2 2l4 -4" /></svg></span>
                      <input type="text" name="dataUrodzenia[]" placeholder="Data urodzenia* (rrrr-mm-dd)" class="pole4">
                      <span class="pole1" id="basic-addon1" style="margin-left: 10px;"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-world"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" /><path d="M3.6 9h16.8" /><path d="M3.6 15h16.8" /><path d="M11.5 3a17 17 0 0 0 0 18" /><path d="M12.5 3a17 17 0 0 1 0 18" /></svg></span>
                      <input type="text" name="pochodzenie[]" placeholder="Pochodzenie*" class="pole4">
                    </div>

                    <div class="input-group mb-3">
                      <span class="pole1" id="basic-addon1"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-home"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l-2 0l9 -9l9 9l-2 0" /><path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7" /><path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6" /></svg></span>
                      <input type="text" name="adres[]" placeholder="Adres*" class="pole3">
                    </div>

                    <div class="input-group mb-3">
                      <span class="pole1" id="basic-addon1"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-number"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 17v-10l7 10v-10" /><path d="M15 17h5" /><path d="M17.5 10m-2.5 0a2.5 3 0 1 0 5 0a2.5 3 0 1 0 -5 0" /></svg></span>
                      <input type="text" name="pesel[]" placeholder="Pesel*" class="pole4">
                      <span class="pole1" id="basic-addon1" style="margin-left: 10px;"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-e-passport"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M2 5m0 2a2 2 0 0 1 2 -2h16a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-16a2 2 0 0 1 -2 -2z" /><path d="M12 12m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" /><path d="M9 12h-7" /><path d="M15 12h7" /></svg></span>
                      <input type="text" name="numerPaszportu[]" placeholder="Numer paszportu*" class="pole4">
                    </div>

                    <div class="input-group mb-3">
                      <span class="pole1" id="basic-addon1"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-number"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 17v-10l7 10v-10" /><path d="M15 17h5" /><path d="M17.5 10m-2.5 0a2.5 3 0 1 0 5 0a2.5 3 0 1 0 -5 0" /></svg></span>
                      <input type="text" name="telefon[]" placeholder="Telefon*" class="pole4">
                      <span class="pole1" id="basic-addon1" style="margin-left: 10px;"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-at"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 12m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" /><path d="M16 12v1.5a2.5 2.5 0 0 0 5 0v-1.5a9 9 0 1 0 -5.5 8.28" /></svg></span>
                      <input type="text" name="email[]" placeholder="Email*" class="pole4">
                    </div>
                    
                    <?php if ($i === $ilosc): ?>
                                <button type="submit" class="btn btn-outline-dark">Zarezerwuj</button>
                            <?php endif; ?>
                        </div><br>
                    <?php endfor; ?>
                </form>
            <?php endif; ?>
        
        <?php else: ?>
            <div class="card p-4 shadow" id="ok">
                <h3><?= $lot['numerLotu'] ?> - <?= $lot['kraj1'] ?> (<?= $lot['miasto1'] ?>) ➔ <?= $lot['kraj2'] ?> (<?= $lot['miasto2'] ?>)</h3>
            <p style="font-family: Impact, 'fantasy'; letter-spacing: 1px; font-size: 20px;">WYJAZD</p>
            <p><strong>Data:</strong> <?= $lot['dataWylotu1'] ?>, <strong>Godzina:</strong> <?= $lot['czasWylotu1'] ?> - <?= $lot['czasPrzylotu1'] ?></p>
            <p style="font-family: Impact, 'fantasy'; letter-spacing: 1px; font-size: 20px;">POWRÓT</p>
            <p><strong>Data:</strong> <?= $lot['dataWylotu2'] ?>, <strong>Godzina:</strong> <?= $lot['czasWylotu2'] ?> - <?= $lot['czasPrzylotu2'] ?></p>
            <p><strong>Czas lotu:</strong> <?= $lot['czasLotu'] ?></p>
            <form method="POST" id="wyborForm">
    <div class="mb-3">
        <label for="klasa"><strong>Wybierz klasę:</strong></label><br>
        <select name="klasa" id="klasa" class="pole2" required>
            <option value="ekonomiczna">Ekonomiczna</option>
            <option value="biznesowa">Biznesowa</option>
            <option value="pierwsza">Pierwsza Klasa</option>
        </select>
    </div>

    <div class="mb-3">
        <label for="typPodrozy"><strong>Typ podróży:</strong></label><br>
        <select name="typ_podrozy" id="typPodrozy" class="pole2" required>
            <option value="jedna">W jedną stronę</option>
            <option value="dwie">W obie strony</option>
        </select>
    </div>

    <div class="mb-3">
        <label for="liczbaBiletow"><strong>Liczba biletów:</strong></label><br>
        <input type="number" name="liczba_biletow" min="1" max="<?= $lot['wolneMiejsca1'] ?>" class="pole2" placeholder="1..." required>
    </div>

    <div class="mb-3">
        <strong>Cena za 1 bilet:</strong> <span id="cenaBiletu">0 PLN</span>
    </div>

    <button type="submit" class="btn btn-outline-dark">Dalej</button>
</form>
<img src="<?= $lot['imageUrl']?>" alt="<?= $lot['kraj2']?>">
</div>
        <?php endif; ?>

    </div>
<?php else: ?>
    <script>
        alert("Brak danych lotu.");
    </script>
<?php endif; ?>

<script>
    const klasaSelect = document.getElementById("klasa");
    const typPodrozySelect = document.getElementById("typPodrozy");
    const cenaBiletuSpan = document.getElementById("cenaBiletu");
    const liczbaBiletowInput = document.querySelector("input[name='liczba_biletow']");

    const ceny = {
        ekonomiczna: <?= number_format((float)$lot['cenaKlasaEkonomiczna'], 2, '.', '') ?>,
        biznesowa: <?= number_format((float)$lot['cenaKlasaBiznesowa'], 2, '.', '') ?>,
        pierwsza: <?= number_format((float)$lot['cenaPierwszaKlasa'], 2, '.', '') ?>
    };

    const cenaJednaStrona = <?= number_format((float)$lot['cenaJednaStrona'], 2, '.', '') ?>;
    const cenaDwieStronyEkonomiczna = <?= number_format((float)$lot['cenaKlasaEkonomiczna'], 2, '.', '') ?>;
    const cenaDwieStronyBiznesowa = <?= number_format((float)$lot['cenaKlasaBiznesowa'], 2, '.', '') ?>;
    const cenaDwieStronyPierwsza = <?= number_format((float)$lot['cenaPierwszaKlasa'], 2, '.', '') ?>;

    function aktualizujOpcjeKlasy() {
        const typ = typPodrozySelect.value;
        
        // Zapamiętaj aktualnie wybraną wartość
        const currentValue = klasaSelect.value;
        
        // Wyczyść listę opcji
        klasaSelect.innerHTML = '';
        
        if (typ === "jedna") {
            // Tylko opcja ekonomiczna dla podróży w jedną stronę
            const option = document.createElement("option");
            option.value = "ekonomiczna";
            option.textContent = "Ekonomiczna";
            klasaSelect.appendChild(option);
        } else {
            // Wszystkie opcje dla podróży w obie strony
            const option1 = document.createElement("option");
            option1.value = "ekonomiczna";
            option1.textContent = "Ekonomiczna";
            klasaSelect.appendChild(option1);
            
            const option2 = document.createElement("option");
            option2.value = "biznesowa";
            option2.textContent = "Biznesowa";
            klasaSelect.appendChild(option2);
            
            const option3 = document.createElement("option");
            option3.value = "pierwsza";
            option3.textContent = "Pierwsza Klasa";
            klasaSelect.appendChild(option3);
        }
        
        // Przywróć poprzednią wartość, jeśli jest dostępna
        if (klasaSelect.querySelector(`option[value="${currentValue}"]`)) {
            klasaSelect.value = currentValue;
        }
    }

    function aktualizujCene() {
        const klasa = klasaSelect.value;
        const typ = typPodrozySelect.value;
        const liczbaBiletow = parseInt(liczbaBiletowInput.value) || 1;
        
        let finalnaCena = 0;

        if (typ === "jedna") {
            finalnaCena = cenaJednaStrona;
        } else {
            if (klasa === "ekonomiczna") {
                finalnaCena = cenaDwieStronyEkonomiczna;
            } else if (klasa === "biznesowa") {
                finalnaCena = cenaDwieStronyBiznesowa;
            } else if (klasa === "pierwsza") {
                finalnaCena = cenaDwieStronyPierwsza;
            }
        }

        const totalCena = finalnaCena * liczbaBiletow;
        cenaBiletuSpan.innerText = `${totalCena.toFixed(2)} PLN`;
    }

    // Aktywowanie zmiany opcji i ceny
    typPodrozySelect.addEventListener("change", () => {
        aktualizujOpcjeKlasy();
        aktualizujCene();
    });
    
    klasaSelect.addEventListener("change", aktualizujCene);
    liczbaBiletowInput.addEventListener("input", aktualizujCene);

    // Inicjalizacja formularza przy załadowaniu strony
    document.addEventListener('DOMContentLoaded', () => {
        aktualizujOpcjeKlasy();
        aktualizujCene();
    });
</script>
</body>
</html>
<?php
$conn->close();
?> 