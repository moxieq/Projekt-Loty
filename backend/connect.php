<?php
$server = "localhost";
$user = "root";
$pass = "";
$db = "loty";

$conn = new mysqli($server, $user, $pass, $db);

if ($conn->connect_error) {
    die("Błąd w połączeniu: " . $conn->connect_error);
}
$conn->set_charset("utf8");

echo "Połączone z bazą danych!";
?>
