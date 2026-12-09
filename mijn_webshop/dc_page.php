<?php
include "includes/db.php";
// Haal de DC producten op uit de database (bijv. ID 1, 2 en 3)
$stmt = $pdo->query("SELECT * FROM producten WHERE id IN (1, 2, 3)");
$producten = $stmt->fetchAll();
?>
<?php include "includes/header.php"; ?>

<main>
    <div class="producten">
        <?php foreach ($producten as $product) { ?>
            <div class="product">
                <img src="images/<?php echo $product['afbeelding']; ?>" alt="<?php echo $product['naam']; ?>">
                <h3><?php echo $product['naam']; ?></h3>
                <p class="prijs">&euro; <?php echo number_format($product['prijs'], 2, ',', '.'); ?></p>
                <a href="detail.php?id=<?php echo $product['id']; ?>" class="knop">Bekijk</a>
            </div>
        <?php } ?>
    </div>
</main>

<?php include "includes/footer.php"; ?>
