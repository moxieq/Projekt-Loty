<?php
session_start();
require "connect.php";

if ($_SESSION['email'] !== 'admin@admin.com') {
    header("Location: login.php");
    exit();
}
if (isset($_POST['add_worker'])) {
    $imie = $_POST['imie'];
    $email = $_POST['email'];

    $stmt = $conn->prepare("INSERT INTO pracownicy (imie, email) VALUES (?, ?)");
    $stmt->bind_param("ss", $imie, $email);
    if ($stmt->execute()) {
        $success_message = "<script>alert('Pracownik został dodany!');</script>";
    } else {
        $error_message = "<script>alert('Wystąpił błąd podczas dodawania pracownika.');</script>";
    }
    $stmt->close();
}
if (isset($_GET['delete_user_id'])) {
    $user_id = $_GET['delete_user_id'];
    $stmt = $conn->prepare("DELETE FROM uzytkownicy WHERE id_uzytkownika = ?");
    $stmt->bind_param("i", $user_id);
    if ($stmt->execute()) {
        $success_message = "<script>alert('Użytkownik został usunięty!');</script>";
    } else {
        $error_message = "<script>alert('Wystąpił błąd podczas usuwania użytkownika.');</script>";
    }
    $stmt->close();
}
$workers_query = "SELECT * FROM pracownicy";
$workers_result = $conn->query($workers_query);

$users_query = "SELECT * FROM uzytkownicy";
$users_result = $conn->query($users_query);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mokhinur's Airlines</title>
    <link rel="website icon" type="png" href="../img/samolot.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../styles/panelAdmin.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
<br><br><br><br><br><br>
<div class="container-fluid">
    <h1 class="text-center mt-4">ADMIN</h1>
    
    <div class="row mt-5">
        <div class="col-md-6">
            <h2>Lista Pracowników</h2>
            <?php if ($workers_result->num_rows > 0) : ?>
                <table class="table table-dark table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Imię</th>
                            <th>Email</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($worker = $workers_result->fetch_assoc()) : ?>
                            <tr>
                                <td><?php echo $worker['id_pracownika']; ?></td>
                                <td><?php echo $worker['imie']; ?></td>
                                <td><?php echo $worker['email']; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else : ?>
                <p id="tekst">Brak pracowników w systemie.</p>
            <?php endif; ?>
            <a href="dodaj.php" class="btn btn-outline-light mt-3">Dodaj <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-square-arrow-right">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
            <path d="M12 16l4 -4l-4 -4" /><path d="M8 12h8" />
            <path d="M3 3m0 2a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v14a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2z" /></svg></a><br>
            <a href="logout.php" class="btn btn-outline-light mt-3"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-logout-2">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M10 8v-2a2 2 0 0 1 2 -2h7a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-7a2 2 0 0 1 -2 -2v-2" />
            <path d="M15 12h-12l3 -3" /><path d="M6 15l-3 -3" /></svg> Wyloguj się</a>
        </div>

        <div class="col-md-6">
            <h2>Lista Użytkowników</h2>
            <?php if ($users_result->num_rows > 0) : ?>
                <table class="table table-dark table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Email</th>
                            <th>Akcje</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($user = $users_result->fetch_assoc()) : ?>
                            <tr>
                                <td><?php echo $user['id_uzytkownika']; ?></td>
                                <td><?php echo $user['email']; ?></td>
                                <td>
                                    <a href="?delete_user_id=<?php echo $user['id_uzytkownika']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Na pewno chcesz usunąć tego użytkownika?');">
                                        <i class="fas fa-trash"></i> Usuń
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else : ?>
                <p>Brak użytkowników w systemie.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>