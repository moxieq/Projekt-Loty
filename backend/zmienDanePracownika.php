<?php
session_start();
require "connect.php";

if (!isset($_SESSION['id_pracownika'])) {
    header("Location: login.php");
    exit();
}

$id_pracownika = $_SESSION['id_pracownika'];
$error = '';
$success = '';

$stmt = $conn->prepare("SELECT imie, nazwisko, email FROM pracownicy WHERE id_pracownika = ?");
$stmt->bind_param("i", $id_pracownika);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("<script>alert('Pracownik nie istnieje!');</script>");
}

$pracownik = $result->fetch_assoc();
$current_imie = $pracownik['imie'];
$current_nazwisko = $pracownik['nazwisko'];
$current_email = $pracownik['email'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_imie = $_POST['imie'] ?? '';
    $new_nazwisko = $_POST['nazwisko'] ?? '';
    $new_email = $_POST['email'] ?? '';
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($new_imie)) {
        $error = "alert('Imię jest wymagane!');";
    } elseif (empty($new_nazwisko)) {
        $error = "alert('Nazwisko jest wymagane!');";
    } elseif (empty($new_email)) {
        $error = "alert('Email jest wymagany!');";
    } elseif (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $error = "alert('Podaj poprawny adres email!');";
    } elseif (!empty($new_password) && $new_password !== $confirm_password) {
        $error = "alert('Nowe hasła nie są identyczne!');";
    } else {
        if (!empty($current_password) || !empty($new_password)) {
            $stmt = $conn->prepare("SELECT haslo FROM pracownicy WHERE id_pracownika = ?");
            $stmt->bind_param("i", $id_pracownika);
            $stmt->execute();
            $result = $stmt->get_result();
            $pracownik = $result->fetch_assoc();
            
            if (!password_verify($current_password, $pracownik['haslo'])) {
                $error = "alert('Aktualne hasło jest nieprawidłowe!');";
            }
        }

        if (empty($error)) {
            if (!empty($new_password)) {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE pracownicy SET imie = ?, nazwisko = ?, email = ?, haslo = ? WHERE id_pracownika = ?");
                $stmt->bind_param("ssssi", $new_imie, $new_nazwisko, $new_email, $hashed_password, $id_pracownika);
            } else {
                $stmt = $conn->prepare("UPDATE pracownicy SET imie = ?, nazwisko = ?, email = ? WHERE id_pracownika = ?");
                $stmt->bind_param("sssi", $new_imie, $new_nazwisko, $new_email, $id_pracownika);
            }

            if ($stmt->execute()) {
                $success = "alert('Dane zostały zaktualizowane!');";
                $current_imie = $new_imie;
                $current_nazwisko = $new_nazwisko;
                $current_email = $new_email;
            } else {
                $error = "alert('Wystąpił błąd podczas aktualizacji danych!');";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zmiana danych - Mokhinur's Airlines</title>
    <link rel="website icon" type="png" href="../img/samolot.png">
    <link rel="stylesheet" href="../styles/zmienDanePracownika.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script>
        window.onload = function() {
            <?php 
            if (!empty($error)) {
                echo $error;
            } 
            if (!empty($success)) {
                echo $success;
            }
            ?>
        };
    </script>
</head>
<body><br><br><br>
    <div class="container">
    <a href="panelPracownika.php" id="wroc"><svg  xmlns="http://www.w3.org/2000/svg"  width="35"  height="35"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-circle-arrow-left"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 21a9 9 0 1 0 0 -18a9 9 0 0 0 0 18" /><path d="M8 12l4 4" /><path d="M8 12h8" /><path d="M12 8l-4 4" /></svg></a>
        <div class="change-data-container">
            <h2 class="form-title">ZMIANA DANYCH PRACOWNIKA</h2>
            
            <form method="POST" action="">
                <div class="input-group mb-3">
                    <span class="pole" id="basic-addon1"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-user"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" /><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /></svg></span>
                    <input type="text" name="imie" placeholder="Imię*" class="pole2" value="<?= htmlspecialchars($current_imie) ?>" required>
                </div>

                <div class="input-group mb-3">
                    <span class="pole" id="basic-addon1"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-users"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" /><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /><path d="M16 3.13a4 4 0 0 1 0 7.75" /><path d="M21 21v-2a4 4 0 0 0 -3 -3.85" /></svg></span>
                    <input type="text" name="nazwisko" placeholder="Nazwisko*" class="pole2" value="<?= htmlspecialchars($current_nazwisko) ?>" required>
                </div>

                <div class="input-group mb-3">
                    <span class="pole" id="basic-addon1"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-at"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 12m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" /><path d="M16 12v1.5a2.5 2.5 0 0 0 5 0v-1.5a9 9 0 1 0 -5.5 8.28" /></svg></span>
                    <input type="email" name="email" placeholder="Email*" class="pole2" value="<?= htmlspecialchars($current_email) ?>" required>
                </div>
                
                <div class="input-group mb-3">
                    <span class="pole" id="basic-addon1"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-lock-password"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 13a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2v-6z" /><path d="M8 11v-4a4 4 0 1 1 8 0v4" /><path d="M15 16h.01" /><path d="M12.01 16h.01" /><path d="M9.02 16h.01" /></svg></span>
                    <input type="password" class="pole2" id="current_password" name="current_password" placeholder="Aktualne hasło* (wymagane do zmiany hasła)">
                </div>
                
                <div class="input-group mb-3">
                    <span class="pole" id="basic-addon1"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-lock"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 13a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2v-6z" /><path d="M11 16a1 1 0 1 0 2 0a1 1 0 0 0 -2 0" /><path d="M8 11v-4a4 4 0 1 1 8 0v4" /></svg></span>
                    <input type="password" class="pole2" id="new_password" name="new_password" placeholder="Nowe hasło* (pozostaw puste jeśli nie chcesz zmieniać)">
                </div>
                
                <div class="input-group mb-3">
                    <span class="pole" id="basic-addon1"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" class="icon icon-tabler icons-tabler-filled icon-tabler-lock"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 2a5 5 0 0 1 5 5v3a3 3 0 0 1 3 3v6a3 3 0 0 1 -3 3h-10a3 3 0 0 1 -3 -3v-6a3 3 0 0 1 3 -3v-3a5 5 0 0 1 5 -5m0 12a2 2 0 0 0 -1.995 1.85l-.005 .15a2 2 0 1 0 2 -2m0 -10a3 3 0 0 0 -3 3v3h6v-3a3 3 0 0 0 -3 -3" /></svg></span>
                    <input type="password" class="pole2" id="confirm_password" name="confirm_password" placeholder="Potwierdź nowe hasło*">
                </div>
                
                <button type="submit" class="btn btn-dark">Zapisz zmiany</button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN6jIeHz" crossorigin="anonymous"></script>
</body>
</html>