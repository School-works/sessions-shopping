<?php
session_start();

if (isset($_POST['azzera'])) {
    session_destroy();
    header("Location: visits.php");
    exit;
}

if (!isset($_SESSION['contatore'])) {
    $_SESSION['contatore'] = 1;
} else {
    $_SESSION['contatore']++;
}

$data_ultima_visita = $_SESSION['ultima_visita'] ?? "Nessuna visita precedente";
$_SESSION['ultima_visita'] = date("d/m/Y H:i:s");
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Contatore visite</title>
    <link rel="stylesheet" href="../servicesStyle/visitsStyle.css">
</head>
<body>
    <div class="container">
        <h2>Hai visitato questa pagina <?= $_SESSION['contatore']; ?> volte durante questa sessione.</h2>
        <p>Ultima visita: <?= htmlspecialchars($data_ultima_visita); ?></p>

        <form method="post">
            <button type="submit" name="azzera">Azzera contatore</button>
        </form>
    </div>
</body>
</html>
