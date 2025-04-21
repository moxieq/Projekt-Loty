<?php
$server = "localhost";
$user = "root";
$pass = "";
$db = "loty";

$conn = new mysqli($server, $user, $pass, $db);
if ($conn->connect_error) {
    die("Błąd połączenia z bazą danych: " . $conn->connect_error);
}

$numerLotu = $_POST['numerLotu'];
$numerSamolotu = $_POST['numerSamolotu'];
$kraj1 = $_POST['kraj1'];
$miasto1 = $_POST['miasto1'];
$kraj2 = $_POST['kraj2'];
$miasto2 = $_POST['miasto2'];
$odleglosc = $_POST['odleglosc'];
$lotniskoWylotu = $_POST['lotniskoWylotu'];
$lotniskoPrzylotu = $_POST['lotniskoPrzylotu'];
$dataWylotu1 = $_POST['dataWylotu1'];
$dataWylotu2 = $_POST['dataWylotu2'];
$czasWylotu1 = $_POST['czasWylotu1'];
$czasPrzylotu1 = $_POST['czasPrzylotu1'];
$czasWylotu2 = $_POST['czasWylotu2'];
$czasPrzylotu2 = $_POST['czasPrzylotu2'];
$czasLotu = $_POST['czasLotu'];
$wolneMiejsca = $_POST['wolneMiejsca'];
$cenaKlasaEkonomiczna = $_POST['cenaKlasaEkonomiczna'];
$cenaKlasaBiznesowa = $_POST['cenaKlasaBiznesowa'];
$cenaPierwszaKlasa = $_POST['cenaPierwszaKlasa'];
$cenaJednaStrona = $_POST['cenaJednaStrona'];
$cenaDwieStrony = $_POST['cenaDwieStrony'];
$imageUrl = $_POST['imageUrl'];

$status = "zaplanowany";
$stmt = $conn->prepare("INSERT INTO statuslotu (status) VALUES (?)");
$stmt->bind_param("s", $status);
$stmt->execute();
$id_statusuLotu = $stmt->insert_id;
$stmt->close();

$sql = "INSERT INTO loty (
    numerLotu, numerSamolotu, kraj1, miasto1, kraj2, miasto2, odleglosc,
    lotniskoWylotu1, lotniskoPrzylotu1, lotniskoWylotu2, lotniskoPrzylotu2,
    dataWylotu1, dataWylotu2, czasWylotu1, czasPrzylotu1, czasWylotu2, czasPrzylotu2,
    czasLotu, id_statusuLotu, wolneMiejsca1, wolneMiejsca2, cenaKlasaEkonomiczna,
    cenaKlasaBiznesowa, cenaPierwszaKlasa, cenaJednaStrona, cenaDwieStrony, imageUrl
) VALUES (
    '$numerLotu', '$numerSamolotu', '$kraj1', '$miasto1', '$kraj2', '$miasto2', '$odleglosc',
    '$lotniskoWylotu', '$lotniskoPrzylotu', '$lotniskoPrzylotu', '$lotniskoWylotu',
    '$dataWylotu1', '$dataWylotu2', '$czasWylotu1', '$czasPrzylotu1', '$czasWylotu2',
    '$czasPrzylotu2', '$czasLotu', '$id_statusuLotu', '$wolneMiejsca', '$wolneMiejsca',
    '$cenaKlasaEkonomiczna', '$cenaKlasaBiznesowa', '$cenaPierwszaKlasa',
    '$cenaJednaStrona', '$cenaDwieStrony', '$imageUrl'
)";

if ($conn->query($sql) === TRUE) {
    header("Location: panelPracownika.php?alert=success");
    exit();
} else {
    echo "<script>alert('Błąd podczas dodawania lotu: ');</script>" . $conn->error;
}
$conn->close();
?>