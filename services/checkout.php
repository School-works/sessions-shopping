<?php
session_start();
if (empty($_SESSION['carrello'])) {
    header("Location: prodotti.php");
    exit;
}
session_destroy();
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Ordine completato</title>
</head>
<body>
    <h2>Grazie per il tuo acquisto!</h2>
    <p>Il tuo ordine è stato confermato.</p>
    <a href="products.php">Torna ai prodotti</a>
</body>
</html>
