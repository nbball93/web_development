<?php
include "includes/db.php";
// 1. Haal het id uit de link (bijv. bestellen.php?id=1)
$id = $_GET['id'] ?? 0;

// 2. Haal het juiste product op uit de database
$stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();
?>
<?php include "includes/header.php"; ?>

<h2>Bestellen: <?php echo $product['naam']; ?></h2>

<!-- 3. Formulier met POST en action naar bedankt.php -->
<form action="bedankt.php" method="post" class="formulier">
    
    <!-- 4. Verborgen veld: stuurt onzichtbaar mee WELK product besteld wordt -->
    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">

    <label>Voornaam:</label>
    <input type="text" name="voornaam" required>

    <label>Achternaam:</label>
    <input type="text" name="achternaam" required>

    <label>E-mailadres:</label>
    <input type="email" name="email" required>

    <label>Aantal:</label>
    <input type="number" name="aantal" value="1" min="1" required>

    <button type="submit" class="knop">Bestelling plaatsen</button>
</form>

<?php include "includes/footer.php"; ?>