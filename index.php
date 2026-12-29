<?php
require "includes/db.php";
require "includes/header.php";
?>

<section class="hero">
    <h2>Welcome to <?php echo $shop; ?></h2>
    <p>Fresh desserts, warm pastries and good coffee, made every day.</p>
    <a class="btn" href="menu.php">See our menu</a>
</section>

<h2>Our newest desserts</h2>
<div class="cards">
<?php
$result = $conn->query("SELECT * FROM desserts ORDER BY id DESC LIMIT 3");

while ($row = $result->fetch_assoc()) { ?>
    <div class="card">
        <img src="images/<?php echo $row['image']; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
        <div class="card-body">
            <h3><?php echo htmlspecialchars($row['name']); ?></h3>
            <p><?php echo htmlspecialchars($row['description']); ?></p>
            <p class="price">$<?php echo number_format($row['price'], 2); ?></p>
            <a class="btn" href="order.php?dessert=<?php echo $row['id']; ?>">Order</a>
        </div>
    </div>
<?php } ?>
</div>

<h2>Browse by category</h2>
<div class="chips">
<?php
$result = $conn->query("SELECT * FROM categories ORDER BY name");
while ($row = $result->fetch_assoc()) { ?>
    <a class="chip" href="menu.php?cat=<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['name']); ?></a>
<?php } ?>
</div>

<?php require "includes/footer.php"; ?>
