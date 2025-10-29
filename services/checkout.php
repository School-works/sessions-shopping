<?php
session_start();
if (empty($_SESSION['carrello'])) {
    header("Location: products.php");
    exit;
}
session_destroy();
?>

<!DOCTYPE html>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Ordine completato</title>
    <link rel="stylesheet" href="../servicesStyle/checkoutStyle.css">
</head>
<body>
    <div class="container">
        <h2>Grazie per il tuo acquisto!</h2>
        <p>Il tuo ordine è stato confermato.</p>
        <a href="products.php">Torna ai prodotti</a>
    </div>
</body>
</html>
