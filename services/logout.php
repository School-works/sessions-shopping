<?php
session_start();
session_destroy();
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Logout</title>
    <link rel="stylesheet" href="../servicesStyle/logoutStyle.css">
</head>
<body>
    <div class="container">
        <h2>Logout effettuato</h2>
        <p>Hai terminato la sessione correttamente.</p>
        <a href="login.php">Torna al login</a>
    </div>
</body>
</html>
