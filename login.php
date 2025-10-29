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
</head>
<body>
    <h2>Login</h2>

    <?php if ($errore) echo "<p style='color:red;'>$errore</p>"; ?>

    <form method="post">
        <label>Username: <input type="text" name="username" required></label><br>
        <label>Password: <input type="password" name="password" required></label><br>
        <button type="submit">Accedi</button>
    </form>
</body>
</html>
