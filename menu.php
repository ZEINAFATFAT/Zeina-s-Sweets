<?php
require "includes/db.php";


$cat = 0;
$q   = "";
if (isset($_GET['cat'])) {
    $cat = (int) $_GET['cat'];
}
if (isset($_GET['q'])) {
    $q = trim($_GET['q']);
}


$sql = "SELECT desserts.*, categories.name AS category
        FROM desserts
        JOIN categories ON desserts.category_id = categories.id";

if ($cat > 0) {
    $sql = $sql . " WHERE desserts.category_id = $cat";
} elseif ($q != "") {
    $safe = $conn->real_escape_string($q);  
    $sql = $sql . " WHERE desserts.name LIKE '%$safe%' OR desserts.description LIKE '%$safe%'";
}
$sql = $sql . " ORDER BY categories.name, desserts.name";

$result = $conn->query($sql);

require "includes/header.php";
?>

<h2>Our Menu</h2>


<form method="get" action="menu.php" class="search-form">
    <label for="q">Search for a dessert</label>
    <input type="text" id="q" name="q" value="<?php echo htmlspecialchars($q); ?>">
    <button type="submit">Search</button>
</form>

<div class="chips">
    <a class="chip" href="menu.php">All</a>
    <?php
    $cats = $conn->query("SELECT * FROM categories ORDER BY name");
    while ($c = $cats->fetch_assoc()) { ?>
        <a class="chip" href="menu.php?cat=<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></a>
    <?php } ?>
</div>

<p><?php echo $result->num_rows; ?> desserts found.</p>

<div class="cards">
<?php while ($row = $result->fetch_assoc()) { ?>
    <div class="card">
        <img src="images/<?php echo $row['image']; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
        <div class="card-body">
            <h3><?php echo htmlspecialchars($row['name']); ?></h3>
            <p class="cat"><?php echo htmlspecialchars($row['category']); ?></p>
            <p><?php echo htmlspecialchars($row['description']); ?></p>
            <p class="price">$<?php echo number_format($row['price'], 2); ?></p>
            <a class="btn" href="order.php?dessert=<?php echo $row['id']; ?>">Order</a>
        </div>
    </div>
<?php } ?>
</div>

<?php require "includes/footer.php"; ?>
