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
</head>
<body>
    <h2>Catalogo Prodotti</h2>

    <ul>
        <?php foreach ($prodotti as $id => $p): ?>
            <li>
                <?php echo $p["nome"]; ?> - €<?php echo $p["prezzo"]; ?>
                <form action="shoppingCart.php" method="post" style="display:inline;">
                    <input type="hidden" name="id" value="<?php echo $id; ?>">
                    <button type="submit">Aggiungi al carrello</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>

    <a href="shoppingCart.php">Vai al carrello</a>
</body>
</html>
