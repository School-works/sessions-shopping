<?php
session_start();

if (!isset($_SESSION['utente'])) {
    header("Location: login.php");
    exit;
}

$utente = $_SESSION['utente'];
$login_time = $_SESSION['login_time'];
$tempo_trascorso = time() - $login_time;
$minuti = floor($tempo_trascorso / 60);
$secondi = $tempo_trascorso % 60;
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Home</title>
    <link rel="stylesheet" href="../servicesStyle/homeStyle.css">
</head>
<body>
    <div class="container">
        <h2>Benvenuto, <?php echo htmlspecialchars($utente); ?>!</h2>
        <p>Sei loggato da <?php echo "$minuti minuti e $secondi secondi."; ?></p>
        <a href="logout.php">Logout</a>
    </div>
</body>
</html>

