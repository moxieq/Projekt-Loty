<?php
require "connect.php";
echo "<link rel='stylesheet' href='../styles/rezerwacje.css'>";

$sql = "SELECT loty.numerLotu, loty.kraj1, loty.kraj2, rezerwacje.imie, rezerwacje.nazwisko, 
        rezerwacje.dataUrodzenia, rezerwacje.pochodzenie, rezerwacje.adres, rezerwacje.pesel, rezerwacje.numerPaszportu, 
        rezerwacje.telefon, rezerwacje.email, rezerwacje.klasa, rezerwacje.dataRezerwacji, rezerwacje.strona, rezerwacje.cena 
        FROM rezerwacje JOIN loty ON loty.id_lotu = rezerwacje.id_lotu 
        ORDER BY dataRezerwacji DESC;";
$result = $conn->query($sql);

echo "<div class='rezerwacja-container'>";

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<div class='card'>";
        echo "<div class='card-header'>";
        echo "<h3>Rezerwacja lotu " . htmlspecialchars($row['numerLotu']) . "</h3>";
        echo "<span class='trasa'>" . htmlspecialchars($row['kraj1']) . " → " . htmlspecialchars($row['kraj2']) . "</span>";
        echo "</div>";
        
        echo "<div class='card-body'>";
        echo "<div class='dane-osobowe'>";
        echo "<h4>DANE OSOBOWE</h4>";
        echo "<p><strong>Imię i nazwisko:</strong> " . htmlspecialchars($row['imie']) . " " . htmlspecialchars($row['nazwisko']) . "</p>";
        echo "<p><strong>Data urodzenia:</strong> " . htmlspecialchars($row['dataUrodzenia']) . "</p>";
        echo "<p><strong>Pochodzenie:</strong> " . htmlspecialchars($row['pochodzenie']) . "</p>";
        echo "<p><strong>Adres:</strong> " . htmlspecialchars($row['adres']) . "</p>";
        echo "<p><strong>PESEL:</strong> " . htmlspecialchars($row['pesel']) . "</p>";
        echo "<p><strong>Nr paszportu:</strong> " . htmlspecialchars($row['numerPaszportu']) . "</p>";
        echo "</div>";
        
        echo "<div class='dane-kontaktowe'>";
        echo "<h4>DANE KONTAKTOWE</h4>";
        echo "<p><strong>Telefon:</strong> " . htmlspecialchars($row['telefon']) . "</p>";
        echo "<p><strong>Email:</strong> " . htmlspecialchars($row['email']) . "</p>";
        echo "</div>";
        
        echo "<div class='dane-lotu'>";
        echo "<h4>SZCZEGÓŁY LOTU</h4>";
        echo "<p><strong>Klasa:</strong> " . htmlspecialchars($row['klasa']) . "</p>";
        echo "<p><strong>Data rezerwacji:</strong> " . htmlspecialchars($row['dataRezerwacji']) . "</p>";
        echo "<p><strong>Strona rezerwacji:</strong> " . htmlspecialchars($row['strona']) . "</p>";
        echo "<p><strong>Cena:</strong> " . number_format($row['cena'], 2, ',', ' ') . " PLN</p>";
        echo "</div>";
        echo "</div>";
        
        echo "</div>";
    }
} else {
    echo "<div class='brak-rezerwacji'>Brak rezerwacji do wyświetlenia</div>";
}

echo "</div>";
$conn->close();
?>