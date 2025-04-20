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
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST['email']) && !empty($_POST['temat']) && !empty($_POST['wiadomosc'])) {
        $email = $conn->real_escape_string($_POST['email']);
        $temat = $conn->real_escape_string($_POST['temat']);
        $wiadomosc = $conn->real_escape_string($_POST['wiadomosc']);

        $sql = "INSERT INTO kontakt (email, temat, wiadomosc) VALUES ('$email', '$temat', '$wiadomosc')";

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Wiadomość została wysłana!');</script>";
        } else {
            echo "<script>alert('Błąd podczas wysyłania wiadomości: " . $conn->error . "');</script>";
        }
    } else {
        echo "<script>alert('Wszystkie pola są wymagane!');</script>";
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="pl">
  <head>
    <meta charset="utf-8" />
    <link rel="icon" href="%PUBLIC_URL%/favicon.ico" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="theme-color" content="#000000" />
    <meta name="description" content="Web site created using create-react-app" />
    <link rel="apple-touch-icon" href="%PUBLIC_URL%/logo192.png" />
    <link rel="manifest" href="%PUBLIC_URL%/manifest.json" />
    <title>Mokhinur's Airlanes</title>
    <link rel="website icon" type="png" href="img/samolot.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="formularz.css">
  </head>
  <body>
    <nav class="navbar navbar-expand-lg navbar-light navbar-transparent">
      <a class="navbar-brand" href="http://localhost:3000/" style="margin-left: 50px;">MOKHINUR'S AIRLANES 
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-plane">
          <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
          <path d="M16 10h4a2 2 0 0 1 0 4h-4l-4 7h-3l2 -7h-4l-2 2h-3l2 -4l-2 -4h3l2 2h4l-2 -7h3z"/>
        </svg>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#container1" aria-controls="container1" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div id="container1" class="collapse navbar-collapse">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link" href="http://localhost:4200/"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-search">
              <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
              <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/>
              <path d="M21 21l-6 -6"/>
             </svg> SZUKAJ</a>
          </li>  
          <li class="nav-item">
            <a class="nav-link" href="#"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-timezone">
              <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
              <path d="M20.884 10.554a9 9 0 1 0 -10.337 10.328"/>
              <path d="M3.6 9h16.8"/>
              <path d="M3.6 15h6.9"/>
              <path d="M11.5 3a17 17 0 0 0 -1.502 14.954"/>
              <path d="M12.5 3a17 17 0 0 1 2.52 7.603"/>
              <path d="M18 18m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"/>
              <path d="M18 16.5v1.5l.5 .5"/>
            </svg> LAST MINUTE</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-world-cog">
              <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
              <path d="M21 12a9 9 0 1 0 -8.979 9"/>
              <path d="M3.6 9h16.8"/>
              <path d="M3.6 15h8.9"/>
              <path d="M11.5 3a17 17 0 0 0 0 18"/>
              <path d="M12.5 3a16.992 16.992 0 0 1 2.522 10.376"/>
              <path d="M19.001 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/>
              <path d="M19.001 15.5v1.5"/>
              <path d="M19.001 21v1.5"/>
              <path d="M22.032 17.25l-1.299 .75"/>
              <path d="M17.27 20l-1.3 .75"/>
              <path d="M15.97 17.25l1.3 .75"/>
              <path d="M20.733 20l1.3 .75"/>
            </svg> WINTER 2025</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-world-star">
              <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
              <path d="M21 12a9 9 0 1 0 -9.968 8.948"/>
              <path d="M3.6 9h16.8"/>
              <path d="M3.6 15h6.4"/>
              <path d="M11.5 3a17.001 17.001 0 0 0 -1.886 13.802"/>
              <path d="M12.5 3a16.982 16.982 0 0 1 2.549 8.01"/>
              <path d="M17.8 20.817l-2.172 1.138a.392 .392 0 0 1 -.568 -.41l.415 -2.411l-1.757 -1.707a.389 .389 0 0 1 .217 -.665l2.428 -.352l1.086 -2.193a.392 .392 0 0 1 .702 0l1.086 2.193l2.428 .352a.39 .39 0 0 1 .217 .665l-1.757 1.707l.414 2.41a.39 .39 0 0 1 -.567 .411l-2.172 -1.138z"/>
            </svg> OFERTY</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-settings">
              <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
              <path d="M10.325 4.317c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756 .426 1.756 2.924 0 3.35a1.724 1.724 0 0 0 -1.066 2.573c.94 1.543 -.826 3.31 -2.37 2.37a1.724 1.724 0 0 0 -2.572 1.065c-.426 1.756 -2.924 1.756 -3.35 0a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37c1 .608 2.296 .07 2.572 -1.065z" />
              <path d="M9 12a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" /></svg></a>
          </li>
        </ul>
      </div>
    </nav>

    <div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-7">
      <div class="card p-5 shadow-lg" style="backdrop-filter: blur(10px); background: rgba(255, 255, 255, 0.2);">
        <h2 class="text-center mb-4">SKONTAKTUJ SIĘ Z NAMI</h2>
        <form action="" method="POST">  
        <div class="input-group mb-3">
                    <span class="pole" id="basic-addon1"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-at">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M12 12m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                        <path d="M16 12v1.5a2.5 2.5 0 0 0 5 0v-1.5a9 9 0 1 0 -5.5 8.28" /></svg></span>
                    <input type="email" name="email" id="email" placeholder="E-mail*" class="pole">
          </div>

          <div class="input-group mb-3">
                    <span class="pole" id="basic-addon1"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-pencil">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                      <path d="M4 20h4l10.5 -10.5a2.828 2.828 0 1 0 -4 -4l-10.5 10.5v4" />
                    <path d="M13.5 6.5l4 4" /></svg></svg></span>
                    <input type="text" name="temat" id="temat" placeholder="Temat" class="pole">
          </div>

          <div class="input-group mb-3">
                    <span class="pole" id="basic-addon1"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-message">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                      <path d="M8 9h8" /><path d="M8 13h6" />
                    <path d="M18 4a3 3 0 0 1 3 3v8a3 3 0 0 1 -3 3h-5l-5 3v-3h-2a3 3 0 0 1 -3 -3v-8a3 3 0 0 1 3 -3h12z" /></svg></span>
                    <textarea class="pole" name="wiadomosc" id="wiadomosc" rows="4" placeholder="Wpisz swoją wiadomość" required></textarea>
          </div>
          
          <button type="submit" class="btn btn-dark w-100">Wyślij</button>
        </form>
      </div>
    </div>
  </div>
</div>
</body>
</html>