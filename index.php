<?php
session_start();
?>

<!DOCTYPE html>
<html lang="it">
    <link rel="stylesheet" href="style.css">
<head>
    <meta charset="UTF-8">
    <title>document</title>
</head>
<body>


    <div class="menu">
        <h3>Esercizi disponibili:</h3>
        <a href="services\visits.php">Contatore Visite</a>
        <a href="services\login.php">Login / Sessione Utente</a>
        <a href="services\products.php">Carrello Spesa</a>
    </div>

    <p style="margin-top: 50px; color: #666;">
        © <?php echo date("Y"); ?> - Esempio PHP con sessioni
    </p>

</body>
</html>
