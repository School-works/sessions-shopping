<?php
session_start();

$prodotti = [
    1 => ["nome" => "Laptop", "prezzo" => 800],
    2 => ["nome" => "Mouse", "prezzo" => 25],
    3 => ["nome" => "Tastiera", "prezzo" => 40],
    4 => ["nome" => "Monitor", "prezzo" => 200]
];

if (isset($_POST['id'])) {
    $id = (int)$_POST['id'];
    $_SESSION['carrello'][$id] = ($_SESSION['carrello'][$id] ?? 0) + 1;
}

if (isset($_GET['svuota'])) {
    session_destroy();
    header("Location: shoppingCart.php");
    exit;
}

$carrello = $_SESSION['carrello'] ?? [];
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Carrello</title>
    <link rel="stylesheet" href="../servicesStyle/shoppingCartStyle.css">
</head>
<body>
    <div class="container">
        <h2>Il tuo carrello</h2>

        <?php if (empty($carrello)): ?>
            <p>Il carrello è vuoto.</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>Prodotto</th>
                    <th>Quantità</th>
                    <th>Prezzo unitario</th>
                    <th>Totale</th>
                </tr>
                <?php
                $totale = 0;
                foreach ($carrello as $id => $qta):
                    $p = $prodotti[$id];
                    $subtot = $p['prezzo'] * $qta;
                    $totale += $subtot;
                ?>
                <tr>
                    <td><?= htmlspecialchars($p['nome']); ?></td>
                    <td><?= $qta; ?></td>
                    <td>€<?= $p['prezzo']; ?></td>
                    <td>€<?= $subtot; ?></td>
                </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="3" align="right"><strong>Totale:</strong></td>
                    <td><strong>€<?= $totale; ?></strong></td>
                </tr>
            </table>
        <?php endif; ?>

        <a href="products.php">Torna ai prodotti</a>
        <a href="shoppingCart.php?svuota=1">Svuota carrello</a>
    </div>
</body>
</html>
