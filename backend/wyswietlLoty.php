<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mokhinur's Airlines</title>
    <link rel="website icon" type="png" href="../img/logo.png">
    <link rel="stylesheet" href="../styles/wyswietlLoty.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN6jIeHz" crossorigin="anonymous"></script>
</head>
<body>

<div class="input-group mb-3">
    <span class="pole1" id="basic-addon1">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-search">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
            <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/>
            <path d="M21 21l-6 -6"/>
        </svg>
    </span>
    <input type="search" placeholder="SZUKAJ*" class="pole2">
</div><br>

<?php
require "connect.php";

$sql = "SELECT numerLotu, numerSamolotu, kraj1, miasto1, kraj2, miasto2, lotniskoWylotu1, lotniskoPrzylotu2,
        dataWylotu1, dataWylotu2, czasWylotu1, czasPrzylotu1, czasWylotu2, czasPrzylotu2, czasLotu, wolneMiejsca1, 
        wolneMiejsca2, cenaKlasaEkonomiczna, cenaKlasaBiznesowa, cenaPierwszaKlasa, cenaJednaStrona, cenaDwieStrony
        FROM loty;";

$result = $conn->query($sql);
while ($row = $result->fetch_array()) {
    echo "<div class='lot-container'>";
    echo "<div class='ticket'>";
    echo "<h3 class='ticket-title'>LOT: " . htmlspecialchars($row['numerLotu']) . "</h3>";
    echo "<p class='ticket-info'>Samolot: " . htmlspecialchars($row['numerSamolotu']) . "</p>";
    echo "<p class='ticket-info'>" . htmlspecialchars($row['miasto1']) . ", " . htmlspecialchars($row['kraj1']) . " - " .
         htmlspecialchars($row['miasto2']) . ", " . htmlspecialchars($row['kraj2']) . "</p>";
    echo "<p class='ticket-info'>Wylot: " . htmlspecialchars($row['dataWylotu1']) . " - " . htmlspecialchars($row['czasWylotu1']) . "</p>";
    echo "<p class='ticket-info'>Przylot: " . htmlspecialchars($row['dataWylotu2']) . " - " . htmlspecialchars($row['czasWylotu2']) . "</p>";
    echo "<p class='ticket-info'>Lot trwa: " . htmlspecialchars($row['czasLotu']) . "</p>";
    echo "<p class='ticket-info'>Wolne miejsca: " . htmlspecialchars($row['wolneMiejsca1']) . " / " . htmlspecialchars($row['wolneMiejsca2']) . "</p>";
    echo "<p class='ticket-info'>Ceny: <br>Ekonomiczna - " . htmlspecialchars($row['cenaKlasaEkonomiczna']) . " PLN,<br>
          Biznesowa - " . htmlspecialchars($row['cenaKlasaBiznesowa']) . " PLN,<br>
          Pierwsza Klasa - " . htmlspecialchars($row['cenaPierwszaKlasa']) . " PLN</p><br>";
    echo "</div>";
    echo "</div>";
    echo "<br>";
}

$conn->close();
?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.querySelector('.pole2');

    searchInput.addEventListener('input', function () {
        const filter = this.value.toLowerCase();
        const lots = document.querySelectorAll('.lot-container');

        lots.forEach(function (lot) {
            const text = lot.innerText.toLowerCase();
            if (text.includes(filter)) {
                lot.style.display = '';
            } else {
                lot.style.display = 'none';
            }
        });
    });
});
</script>

</body>
</html>