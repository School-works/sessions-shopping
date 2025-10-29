<?php
session_start();

if (isset($_SESSION['utente'])) {
    header("Location: home.php");
    exit;
}

$utenti = [
    "admin" => "1234",
    "mario" => "ciao",
    "anna"  => "password"
];

$errore = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST["username"] ?? "";
    $pass = $_POST["password"] ?? "";

    if (isset($utenti[$user]) && $utenti[$user] === $pass) {
        $_SESSION["utente"] = $user;
        $_SESSION["login_time"] = time();
        header("Location: home.php");
        exit;
    } else {
        $errore = "Credenziali non valide.";
    }
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="../servicesStyle/loginStyle.css">
</head>
<body>
    <div class="container">
        <h2>Login</h2>

        <?php if ($errore): ?>
            <p class="error"><?= $errore; ?></p>
        <?php endif; ?>

        <form method="post">
            <label>Username:<br><input type="text" name="username" required></label>
            <label>Password:<br><input type="password" name="password" required></label>
            <button type="submit">Accedi</button>
        </form>
    </div>
</body>
</html>
