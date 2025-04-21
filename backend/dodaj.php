<?php
require "connect.php";

if (isset($_POST['add_worker'])) {
    $imie = $_POST['imie'];
    $nazwisko = $_POST['nazwisko'];
    $email = $_POST['email'];
    $haslo = password_hash($_POST['haslo'], PASSWORD_DEFAULT);
    $dataZatrudnienia = $_POST['dataZatrudnienia'];

    $stmt = $conn->prepare("INSERT INTO pracownicy (imie, nazwisko, email, haslo, dataZatrudnienia) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $imie, $nazwisko, $email, $haslo, $dataZatrudnienia);
    
    if ($stmt->execute()) {
        $success_message = "<script>alert('Pracownik został dodany!');</script>";
    } else {
        $error_message = "<script>alert('Wystąpił błąd podczas dodawania pracownika.');</script>";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dodaj Pracownika - Mokhinur's Airlines</title>
    <link rel="website icon" type="png" href="../img/samolot.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../styles/dodaj.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
<br><br><br>
<div class="container-fluid">
    <a href="panelAdmin.php" id="wroc"><svg  xmlns="http://www.w3.org/2000/svg"  width="35"  height="35"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-circle-arrow-left">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M12 21a9 9 0 1 0 0 -18a9 9 0 0 0 0 18" />
                <path d="M8 12l4 4" />
                <path d="M8 12h8" />
            <path d="M12 8l-4 4" /></svg></a>
    <h1 class="text-center mt-4">DODAJ NOWEGO PRACOWNIKA</h1>

    <?php
    if (isset($success_message)) {
        echo "<script>alert('$success_message');</script>";
    }

    if (isset($error_message)) {
        echo "<script>alert('$error_message');</script>";
    }
    ?>

    <form action="" method="POST" class="mt-5">
        <div class="input-group mb-3">
            <span class="pole" id="basic-addon1"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-signature">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M3 17c3.333 -3.333 5 -6 5 -8c0 -3 -1 -3 -2 -3s-2.032 1.085 -2 3c.034 2.048 1.658 4.877 2.5 6c1.5 2 2.5 2.5 3.5 1l2 -3c.333 2.667 1.333 4 3 4c.53 0 2.639 -2 3 -2c.517 0 1.517 .667 3 2" /></svg></span>
            <input type="text" name="imie" placeholder="Imię*" class="pole"><br><br>
        </div>

        <div class="input-group mb-3">
            <span class="pole" id="basic-addon1"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-signature">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M3 17c3.333 -3.333 5 -6 5 -8c0 -3 -1 -3 -2 -3s-2.032 1.085 -2 3c.034 2.048 1.658 4.877 2.5 6c1.5 2 2.5 2.5 3.5 1l2 -3c.333 2.667 1.333 4 3 4c.53 0 2.639 -2 3 -2c.517 0 1.517 .667 3 2" /></svg></span>
            <input type="text" name="nazwisko" placeholder="Nazwisko*" class="pole"><br><br>
        </div>

        <div class="input-group mb-3">
            <span class="pole" id="basic-addon1"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-at">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M12 12m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                <path d="M16 12v1.5a2.5 2.5 0 0 0 5 0v-1.5a9 9 0 1 0 -5.5 8.28" /></svg></span>
            <input type="email" name="email" placeholder="E-mail*" class="pole">
        </div>

        <div class="input-group mb-3">
            <span class="pole" id="basic-addon1"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-lock">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M5 13a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2v-6z" />
                <path d="M11 16a1 1 0 1 0 2 0a1 1 0 0 0 -2 0" />
                <path d="M8 11v-4a4 4 0 1 1 8 0v4" /></svg></span>
            <input type="password" name="haslo" placeholder="Hasło*" class="pole"><br><br>
        </div>

        <div class="input-group mb-3">
            <span class="pole" id="basic-addon1"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-calendar-check">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
            <path d="M11.5 21h-5.5a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v6" />
            <path d="M16 3v4" />
            <path d="M8 3v4" /><path d="M4 11h16" />
            <path d="M15 19l2 2l4 -4" /></svg></span>
            <input type="date" name="dataZatrudnienia" placeholder="Data zatrudnienia*" class="pole"><br><br>
        </div>

        <button type="submit" name="add_worker" class="btn btn-outline-light d-flex justify-content-center mx-auto"><strong><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-square-arrow-right">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
            <path d="M12 16l4 -4l-4 -4" /><path d="M8 12h8" />
            <path d="M3 3m0 2a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v14a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2z" /></svg></strong></button>
    </form>
</div>

</body>
</html>