<?php
session_start();

$server = "localhost";
$user = "root";
$pass = "";
$db = "loty";
$conn = new mysqli($server, $user, $pass, $db);

if ($conn->connect_error) {
    die("Błąd połączenia: " . $conn->connect_error);
}
$conn->set_charset("utf8");

$required_tables = ['loty', 'uzytkownicy', 'rezerwacje'];
foreach ($required_tables as $table) {
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    if ($result->num_rows == 0) {
        die("Błąd: Tabela $table nie istnieje w bazie danych.");
    }
}

if (!isset($_POST['id_lotu']) || !isset($_POST['liczba_biletow']) || !isset($_POST['klasa']) || !isset($_POST['typ_podrozy'])) {
    die("Brak wymaganych danych w formularzu. Sprawdź czy wszystkie pola są wypełnione.");
}

$id_lotu = (int)$_POST['id_lotu'];
$liczba_biletow = (int)$_POST['liczba_biletow'];
$klasa = $_POST['klasa'];
$typ_podrozy = $_POST['typ_podrozy'];

if ($liczba_biletow <= 0) {
    die("Liczba biletów musi być większa od 0.");
}

$required_fields = ['imie', 'nazwisko', 'dataUrodzenia', 'pochodzenie', 'adres', 'pesel', 'numerPaszportu', 'telefon', 'email'];
foreach ($required_fields as $field) {
    if (!isset($_POST[$field]) || !is_array($_POST[$field]) || count($_POST[$field]) !== $liczba_biletow) {
        die("Nieprawidłowe dane dla pola: $field");
    }
}

$conn->begin_transaction();

try {
    $stmtLot = $conn->prepare("SELECT * FROM loty WHERE id_lotu = ?");
    $stmtLot->bind_param("i", $id_lotu);
    $stmtLot->execute();
    $resultLot = $stmtLot->get_result();
    $lot = $resultLot->fetch_assoc();
    $stmtLot->close();
    
    if (!$lot) {
        throw new Exception("Nie znaleziono lotu o podanym ID.");
    }

    if ($typ_podrozy === "jedna") {
        if ($lot['wolneMiejsca1'] < $liczba_biletow) {
            throw new Exception("Brak wystarczającej liczby wolnych miejsc. Dostępne: {$lot['wolneMiejsca1']}, żądane: $liczba_biletow");
        }
    } else {
        if ($lot['wolneMiejsca1'] < $liczba_biletow || $lot['wolneMiejsca2'] < $liczba_biletow) {
            throw new Exception("Brak wystarczającej liczby wolnych miejsc. Dostępne (wylot): {$lot['wolneMiejsca1']}, dostępne (powrót): {$lot['wolneMiejsca2']}, żądane: $liczba_biletow");
        }
    }

    if ($typ_podrozy === "jedna") {
        $cena = $lot['cenaJednaStrona'];
    } else {
        $cena = match($klasa) {
            'ekonomiczna' => $lot['cenaKlasaEkonomiczna'],
            'biznesowa' => $lot['cenaKlasaBiznesowa'],
            'pierwsza' => $lot['cenaPierwszaKlasa'],
            default => throw new Exception("Nieznana klasa podróży: $klasa")
        };
    }

    for ($i = 0; $i < $liczba_biletow; $i++) {
        $email = filter_var($_POST['email'][$i], FILTER_VALIDATE_EMAIL);
        if (!$email) {
            throw new Exception("Nieprawidłowy format email: " . htmlspecialchars($_POST['email'][$i]));
        }

        $stmtUser = $conn->prepare("SELECT id_uzytkownika FROM uzytkownicy WHERE email = ?");
        $stmtUser->bind_param("s", $email);
        $stmtUser->execute();
        $resultUser = $stmtUser->get_result();
        
        if ($resultUser->num_rows === 0) {
            $stmtInsertUser = $conn->prepare("
                INSERT INTO uzytkownicy (email, imie, nazwisko, telefon) 
                VALUES (?, ?, ?, ?)
            ");
            $stmtInsertUser->bind_param("ssss", 
                $email,
                $_POST['imie'][$i],
                $_POST['nazwisko'][$i],
                $_POST['telefon'][$i]
            );
            if (!$stmtInsertUser->execute()) {
                throw new Exception("Błąd podczas tworzenia użytkownika: " . $stmtInsertUser->error);
            }
            $id_uzytkownika = $stmtInsertUser->insert_id;
            $stmtInsertUser->close();
        } else {
            $userData = $resultUser->fetch_assoc();
            $id_uzytkownika = $userData['id_uzytkownika'];
        }
        $stmtUser->close();

        $stmtInsertRezerwacja = $conn->prepare("
            INSERT INTO rezerwacje 
            (id_lotu, id_uzytkownika, imie, nazwisko, dataUrodzenia, pochodzenie, adres, pesel, numerPaszportu, telefon, email, klasa, strona, cena) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $klasaDB = match($klasa) {
            'ekonomiczna' => 'klasa ekonomiczna',
            'biznesowa' => 'klasa biznesowa',
            'pierwsza' => 'pierwsza klasa'
        };
        
        $stronaDB = $typ_podrozy === "jedna" ? "jedna strona" : "dwie strony";
        
        $stmtInsertRezerwacja->bind_param("iisssssssssssd",
            $id_lotu, $id_uzytkownika,
            $_POST['imie'][$i], $_POST['nazwisko'][$i], 
            $_POST['dataUrodzenia'][$i], $_POST['pochodzenie'][$i], 
            $_POST['adres'][$i], $_POST['pesel'][$i], 
            $_POST['numerPaszportu'][$i], $_POST['telefon'][$i], 
            $email, $klasaDB, $stronaDB, $cena
        );
        
        if (!$stmtInsertRezerwacja->execute()) {
            throw new Exception("Błąd podczas dodawania rezerwacji: " . $stmtInsertRezerwacja->error);
        }
        $stmtInsertRezerwacja->close();
    }

    if ($typ_podrozy === "jedna") {
        $stmtUpdate = $conn->prepare("UPDATE loty SET wolneMiejsca1 = wolneMiejsca1 - ? WHERE id_lotu = ?");
        $stmtUpdate->bind_param("ii", $liczba_biletow, $id_lotu);
    } else {
        $stmtUpdate = $conn->prepare("UPDATE loty SET wolneMiejsca1 = wolneMiejsca1 - ?, wolneMiejsca2 = wolneMiejsca2 - ? WHERE id_lotu = ?");
        $stmtUpdate->bind_param("iii", $liczba_biletow, $liczba_biletow, $id_lotu);
    }
    
    if (!$stmtUpdate->execute()) {
        throw new Exception("Błąd podczas aktualizacji miejsc: " . $stmtUpdate->error);
    }
    $stmtUpdate->close();

    $conn->commit();
    
    echo '<!DOCTYPE html>
    <html>
    <head>
        <title>Potwierdzenie rezerwacji</title>
        <script>
            alert("Dziękujemy za rezerwację lotu! Twoja rezerwacja została pomyślnie zarejestrowana.");
            window.location.href = "bilet.php?id_lotu='.$id_lotu.'";
        </script>
    </head>
    <body>
    </body>
    </html>';
    exit();

} catch (Exception $e) {
    $conn->rollback();
    error_log("Błąd rezerwacji: " . $e->getMessage());
    echo '<!DOCTYPE html>
    <html>
    <head>
        <title>Błąd rezerwacji</title>
        <script>
            alert("'.addslashes($e->getMessage()).'");
            window.location.href = "rezerwuj.php?id_lotu='.$id_lotu.'";
        </script>
    </head>
    <body>
    </body>
    </html>';
    exit();
}

$conn->close();
?>