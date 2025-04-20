<?php
require "connect.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['haslo']);
    $password2 = trim($_POST['haslo2']);

    if (empty($email) || empty($password) || empty($password2)) {
        $error = "Wszystkie pola są wymagane";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Niepoprawny adres e-mail";
    } elseif ($password !== $password2) {
        $error = "Hasła nie są takie same";
    } elseif (strlen($password) < 6) {
        $error = "Hasło musi mieć co najmniej 6 znaków";
    } else {
        $stmt = $conn->prepare("SELECT id_uzytkownika FROM uzytkownicy WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Ten email już istnieje";
        } else {
            $stmt->close();
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO uzytkownicy (email, haslo) VALUES (?, ?)");
            $stmt->bind_param("ss", $email, $hashedPassword);

            if ($stmt->execute()) {
                $error = "Zarejestrowany!";
            } else {
                $error = "Błąd podczas rejestracji";
            }
        }
        $stmt->close();
    }
    $conn->close();

    echo $error;
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mokhinur's Airlines</title>
    <link rel="website icon" type="png" href="../img/samolot.png">
    <link rel="stylesheet" href="../styles/rejestracja.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>

    document.addEventListener("DOMContentLoaded", function () {
    // Obsługuje wysłanie formularza
    document.getElementById("registerForm").onsubmit = async function(event) {
        event.preventDefault(); // Zatrzymuje domyślne wysłanie formularza

        let formData = new FormData(this); // Tworzy dane formularza

        let response = await fetch("", { // Wysyła dane do tego samego pliku PHP
            method: "POST",
            body: formData
        });

        let text = await response.text(); // Pobiera odpowiedź z PHP

        if (text.trim()) {
            alert(text); // Pokazuje alert z komunikatem (np. błąd lub sukces)
            if (text === "Zarejestrowany!") {
                window.location.href = "login.php"; // Jeśli sukces, przekierowuje do logowania
            }
        }
    };
});
</script>



</head>
<body>

    <div id="container1" class="container-sm">
            <a href="http://localhost:3000/" id="wroc"><svg  xmlns="http://www.w3.org/2000/svg"  width="35"  height="35"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-circle-arrow-left">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M12 21a9 9 0 1 0 0 -18a9 9 0 0 0 0 18" />
                <path d="M8 12l4 4" />
                <path d="M8 12h8" />
            <path d="M12 8l-4 4" /></svg></a>
            <h2>REJESTRACJA</h2>
            <p>Wprowadź dane: </p>
            <form action="" method="POST" id="registerForm">
                <div class="input-group mb-3">
                    <span class="pole" id="basic-addon1"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-at">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M12 12m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                        <path d="M16 12v1.5a2.5 2.5 0 0 0 5 0v-1.5a9 9 0 1 0 -5.5 8.28" /></svg></span>
                    <input type="email" name="email" placeholder="E-mail*" class="pole">
                  </div>

                  <div class="input-group mb-3">
                    <span class="pole" id="basic-addon1"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-lock">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M5 13a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2v-6z" />
                        <path d="M11 16a1 1 0 1 0 2 0a1 1 0 0 0 -2 0" />
                        <path d="M8 11v-4a4 4 0 1 1 8 0v4" /></svg></span>
                        <input type="password" name="haslo" placeholder="Hasło*" class="pole"><br><br>
                </div>
                <div class="input-group mb-3">
                    <span class="pole" id="basic-addon1"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="currentColor"  class="icon icon-tabler icons-tabler-filled icon-tabler-lock">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M12 2a5 5 0 0 1 5 5v3a3 3 0 0 1 3 3v6a3 3 0 0 1 -3 3h-10a3 3 0 0 1 -3 -3v-6a3 3 0 0 1 3 -3v-3a5 5 0 0 1 5 -5m0 12a2 2 0 0 0 -1.995 1.85l-.005 .15a2 2 0 1 0 2 -2m0 -10a3 3 0 0 0 -3 3v3h6v-3a3 3 0 0 0 -3 -3" /></svg></span>
                        <input type="password" name="haslo2" placeholder="Powtórz hasło*" class="pole"><br><br>
                </div>

                <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" role="switch" id="termsSwitch" required>
                        <label class="form-check-label" for="termsSwitch">Wyrażam zgodę na <a href="#" style="color: black; text-decoration: none; margin-right: 210px;"><strong>regulamin</strong></a></label>
                </div>
                <button type="submit" class="btn btn-dark">Zarejestruj się!</button>        
            <a href="login.php" class="btn btn-outline-dark">Mam już konto</a>
            </form>   
    </div> 
</body>
</html>