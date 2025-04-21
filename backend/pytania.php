<?php
require "connect.php";
echo "<link rel='stylesheet' href='../styles/pytania.css'>";

$sql = "SELECT email, temat, wiadomosc, dataWyslania FROM kontakt ORDER BY dataWyslania DESC;";
$result = $conn->query($sql);

echo "<div class='pytania-container'>";

while ($row = $result->fetch_array()) {
    echo "<div class='message-card'>";
    echo "<h3>" . htmlspecialchars($row['temat']) . "<p id='dataWyslania'>" . htmlspecialchars($row['dataWyslania']) . "</p>" . "</h3>";
    echo "<p><strong>Od:</strong> " . htmlspecialchars($row['email']) . "</p>";
    echo "<p class='message-body'>" . nl2br(htmlspecialchars($row['wiadomosc'])) . "</p>";
    echo "</div><br>";
}

echo "</div>";
$conn->close();
?>
