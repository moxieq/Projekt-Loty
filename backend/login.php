<?php
session_start();
require "connect.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['haslo']);

    if (empty($email) || empty($password)) {
        $error = "Wszystkie pola są wymagane";
    } else {
        if ($email == 'admin@admin.com') {
            $_SESSION['email'] = $email;
            $_SESSION['rola'] = 'administrator';
            echo "<script>alert('Zalogowano jako administrator!'); window.location.href='panelAdmin.php';</script>";
            exit();
        } else {
            $stmt = $conn->prepare("SELECT id_uzytkownika, haslo FROM uzytkownicy WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $stmt->bind_result($id_uzytkownika, $hashedPassword);
                $stmt->fetch();
                if (password_verify($password, $hashedPassword)) {
                    $_SESSION['id_uzytkownika'] = $id_uzytkownika;
                    $_SESSION['email'] = $email;
                    $_SESSION['rola'] = 'uzytkownik';
                    setcookie("user_email", $email, time() + (86400 * 30), "/");
                    echo "<script>alert('Zalogowano!'); window.location.href='panelUzytkownika.php';</script>";
                    exit();
                } else {
                    $error = "<script>alert('Nieprawidłowe hasło');</script>";
                }
            } else {
                $stmt = $conn->prepare("SELECT id_pracownika, haslo FROM pracownicy WHERE email = ?");
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $stmt->store_result();

                if ($stmt->num_rows > 0) {
                    $stmt->bind_result($id_pracownika, $hashedPassword);
                    $stmt->fetch();
                    if (password_verify($password, $hashedPassword)) {
                        $_SESSION['id_pracownika'] = $id_pracownika;
                        $_SESSION['email'] = $email;
                        $_SESSION['rola'] = 'pracownik';
                        echo "<script>alert('Zalogowano jako pracownik!'); window.location.href='panelPracownika.php';</script>";
                        exit();
                    } else {
                        $error = "<script>alert('Nieprawidłowe hasło');</script>";
                    }
                } else {
                    $error = "<script>alert('Nie znaleziono użytkownika ani pracownika z tym e-mailem');</script>";
                }
            }
            $stmt->close();
        }
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mokhinur's Airlines</title>
    <link rel="website icon" type="png" href="../img/samolot.png">
    <link rel="stylesheet" href="../styles/login.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</head>
<body><div id="container1" class="container-sm">
            <a href="http://localhost:3000/" id="wroc"><svg  xmlns="http://www.w3.org/2000/svg"  width="35"  height="35"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-circle-arrow-left">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M12 21a9 9 0 1 0 0 -18a9 9 0 0 0 0 18" />
                <path d="M8 12l4 4" />
                <path d="M8 12h8" />
            <path d="M12 8l-4 4" /></svg></a>
            <h2>LOGOWANIE</h2>
            <p>Wprowadź dane: </p>
            <form action="" method="POST" id="registerForm">
                <div class="input-group mb-3">
                    <span class="pole" id="basic-addon1"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-at">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M12 12m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                        <path d="M16 12v1.5a2.5 2.5 0 0 0 5 0v-1.5a9 9 0 1 0 -5.5 8.28" /></svg></span>
                    <input type="email" name="email" placeholder="E-mail*" class="pole2">
                  </div>

                  <div class="input-group mb-3">
                    <span class="pole" id="basic-addon1"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-lock">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M5 13a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2v-6z" />
                        <path d="M11 16a1 1 0 1 0 2 0a1 1 0 0 0 -2 0" />
                        <path d="M8 11v-4a4 4 0 1 1 8 0v4" /></svg></span>
                        <input type="password" name="haslo" placeholder="Hasło*" class="pole2"><br><br>
                </div>
                <button type="submit" class="btn btn-dark">Zaloguj się</button><br>        
            <a href="rejestracja.php"id="wroc">Nie mam konta</a><br>
            </form>   
    </div> 
    <?php
    if (!empty($error)) {
    echo $error;}
    ?>
</body> 
</html>