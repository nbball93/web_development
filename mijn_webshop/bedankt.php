<?php
include "includes/db.php";

//voornaam
$voornaam = htmlspecialchars($_POST['voornaam'] ?? '');

//zorg dat het aantal altijd een heel getal is
$aantal = (int) ($_POST['aantal'] ?? 1);

//zoek het bestelde product weer op in de database
$stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
$stmt->execute([$_POST['product_id'] ?? 0]);
$product = $stmt->fetch();

//bereken het totaalbedrag
$totaal = $aantal * ($product['prijs'] ?? 0);
?>
<?php include "includes/header.php"; ?>

<h2>Bedankt, <?php echo $voornaam; ?>!</h2>

<?php if ($product) { ?>
    <p>Je bestelling van de <strong><?php echo $product['naam']; ?></strong> is ontvangen.</p>
    <p>
        Aantal: <?php echo htmlspecialchars($aantal); ?><br>
        Totaalbedrag: &euro; <?php echo number_format($totaal, 2, ',', '.'); ?>
    </p>
<?php } else { ?>
    <p>Er is iets misgegaan bij je bestelling (product niet gevonden).</p>
<?php } ?>

<?php include "includes/footer.php"; ?>