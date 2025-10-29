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
</head>
<body>
    <h2>Hai visitato questa pagina <?php echo $_SESSION['contatore']; ?> volte durante questa sessione.</h2>
    <p>Ultima visita: <?php echo $data_ultima_visita; ?></p>

    <form method="post">
        <button type="submit" name="azzera">Azzera contatore</button>
    </form>
</body>
</html>
