<?php
session_start();

$prodotti = [
    1 => ["nome" => "Laptop", "prezzo" => 800],
    2 => ["nome" => "Mouse", "prezzo" => 25],
    3 => ["nome" => "Tastiera", "prezzo" => 40],
    4 => ["nome" => "Monitor", "prezzo" => 200]
];
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Prodotti</title>
    <link rel="stylesheet" href="../servicesStyle/productsStyle.css">
</head>
<body>
    <div class="container">
        <h2>Catalogo Prodotti</h2>

        <ul>
            <?php foreach ($prodotti as $id => $p): ?>
                <li>
                    <?= $p["nome"]; ?> - €<?= $p["prezzo"]; ?>
                    <form action="shoppingCart.php" method="post">
                        <input type="hidden" name="id" value="<?= $id; ?>">
                        <button type="submit">Aggiungi al carrello</button>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>

        <a href="shoppingCart.php">Vai al carrello</a>
    </div>
</body>
</html>
