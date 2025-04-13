<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "loty";

try {
    // Połączenie z bazą danych
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Błąd połączenia z bazą danych: " . $e->getMessage());
}

// Sprawdzamy, czy formularz został wysłany
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Odbieranie danych z formularza
    $numerLotu = $_POST['numerLotu'] ?? '';
    $numerSamolotu = $_POST['numerSamolotu'] ?? '';
    $kraj1 = $_POST['kraj1'] ?? '';
    $miasto1 = $_POST['miasto1'] ?? '';
    $kraj2 = $_POST['kraj2'] ?? '';
    $miasto2 = $_POST['miasto2'] ?? '';
    $odleglosc = $_POST['odleglosc'] ?? '';
    $lotniskoWylotu = $_POST['lotniskoWylotu'] ?? '';
    $lotniskoPrzylotu = $_POST['lotniskoPrzylotu'] ?? '';
    $dataWylotu1 = $_POST['dataWylotu1'] ?? '';
    $dataPrzylotu1 = $_POST['dataPrzylotu1'] ?? '';
    $dataWylotu2 = $_POST['dataWylotu2'] ?? '';
    $dataPrzylotu2 = $_POST['dataPrzylotu2'] ?? '';
    $czasLotu = $_POST['czasLotu'] ?? '';
    $id_statusuLotu = $_POST['id_statusuLotu'] ?? '';
    $wolneMiejsca = $_POST['wolneMiejsca'] ?? '';

    // Walidacja danych
    if (empty($numerLotu) || empty($numerSamolotu) || empty($dataWylotu1) || empty($dataPrzylotu1)) {
        echo "<script>alert('Wszystkie wymagane pola muszą być wypełnione.');</script>";
    } else {
        // Konwertujemy datę i czas na odpowiedni format (jeśli nie jest w formacie daty i czasu)
        try {
            $dataWylotu1 = date('Y-m-d H:i:s', strtotime($dataWylotu1)); // '2025-04-15 08:30'
            $dataPrzylotu1 = date('Y-m-d H:i:s', strtotime($dataPrzylotu1));
            $dataWylotu2 = date('Y-m-d H:i:s', strtotime($dataWylotu2));
            $dataPrzylotu2 = date('Y-m-d H:i:s', strtotime($dataPrzylotu2));
        } catch (Exception $e) {
            echo "<script>alert('Błąd przy przetwarzaniu dat.');</script>";
            exit;
        }

        // Przygotowanie zapytania SQL do dodania danych do bazy danych
        $sql = "INSERT INTO loty (
                    numerLotu, numerSamolotu, kraj1, miasto1, kraj2, miasto2,
                    odleglosc, lotniskoWylotu, lotniskoPrzylotu,
                    dataWylotu1, dataPrzylotu1, dataWylotu2, dataPrzylotu2,
                    czasLotu, id_statusuLotu, wolneMiejsca
                ) VALUES (
                    :numerLotu, :numerSamolotu, :kraj1, :miasto1, :kraj2, :miasto2,
                    :odleglosc, :lotniskoWylotu, :lotniskoPrzylotu,
                    :dataWylotu1, :dataPrzylotu1, :dataWylotu2, :dataPrzylotu2,
                    :czasLotu, :id_statusuLotu, :wolneMiejsca
                )";

        $stmt = $pdo->prepare($sql);

        // Powiązanie parametrów
        $stmt->bindParam(':numerLotu', $numerLotu);
        $stmt->bindParam(':numerSamolotu', $numerSamolotu);
        $stmt->bindParam(':kraj1', $kraj1);
        $stmt->bindParam(':miasto1', $miasto1);
        $stmt->bindParam(':kraj2', $kraj2);
        $stmt->bindParam(':miasto2', $miasto2);
        $stmt->bindParam(':odleglosc', $odleglosc);
        $stmt->bindParam(':lotniskoWylotu', $lotniskoWylotu);
        $stmt->bindParam(':lotniskoPrzylotu', $lotniskoPrzylotu);
        $stmt->bindParam(':dataWylotu1', $dataWylotu1);
        $stmt->bindParam(':dataPrzylotu1', $dataPrzylotu1);
        $stmt->bindParam(':dataWylotu2', $dataWylotu2);
        $stmt->bindParam(':dataPrzylotu2', $dataPrzylotu2);
        $stmt->bindParam(':czasLotu', $czasLotu);
        $stmt->bindParam(':id_statusuLotu', $id_statusuLotu);
        $stmt->bindParam(':wolneMiejsca', $wolneMiejsca);

        // Wykonanie zapytania
        try {
            if ($stmt->execute()) {
                echo "<script>alert('Lot został dodany do bazy danych.');</script>";
            } else {
                echo "<script>alert('Błąd podczas dodawania lotu.');</script>";
            }
        } catch (PDOException $e) {
            echo "<script>alert('Błąd: " . $e->getMessage() . "');</script>";
        }
    }
}
?>