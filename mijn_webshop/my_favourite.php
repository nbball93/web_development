<?php
include "includes/db.php";
// Haal je favoriete producten op uit de database (pas de ID's gerust aan naar jouw favorieten)
$stmt = $pdo->query("SELECT * FROM producten WHERE id IN (2, 3, 5, 6)");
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