<?php
session_start();
require "connect.php";

if (isset($_COOKIE['user_email'])) {
    echo "<script>alert('Witaj ponownie, " . htmlspecialchars($_COOKIE['user_email']) . "!');</script>";
}

if (!isset($_SESSION['id_uzytkownika'])) {
    header("Location: login.php");
    exit();
}

$id_uzytkownika = $_SESSION['id_uzytkownika'];

$stmt = $conn->prepare("SELECT email FROM uzytkownicy WHERE id_uzytkownika = ?");
$stmt->bind_param("i", $id_uzytkownika);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $email = $row['email'];
} else {
    echo "<script>alert('Użytkownik nie istnieje!');</script>";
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
    <link rel="website icon" type="png" href="../img/samolot.png">
    <link rel="stylesheet" href="../styles/panelUzytkownika.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN6jIeHz" crossorigin="anonymous"></script>
</head>
<body><br>
<div class="panel d-flex flex-column align-items-center justify-content-center mx-auto mt-5">
        <h2>WITAJ</h2>
        <img src="../img/samolot.png" class="profile-img mt-4" id="profilePreview">

        <p class="mt-4" class="tekst1"><a href="" class="tekst1"><strong>Email: </strong><?php echo htmlspecialchars($email); ?></a></p>
        <p class="mb-3" class="tekst2"><a href="mojeBilety.php" class="tekst2"><strong>MOJE BILETY</strong></a></p>

        <a href="zmienDaneUzytkownika.php" class="btn btn-outline-light mb-3">Zmień dane</a>
        <a href="logout.php" class="btn btn-outline-dark btn mb-4">Wyloguj</a>

    </div>
</body>
</html>