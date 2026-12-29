<?php
require "includes/db.php";


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$user = (int) $_SESSION['user_id'];

$msg = "";


if (isset($_POST['order-btn'])) {
    $dessert = (int) $_POST['dessert'];
    $qty     = (int) $_POST['qty'];

    
    $result = $conn->query("SELECT price FROM desserts WHERE id = $dessert");

    if ($qty < 1 || $result->num_rows == 0) {
        $msg = "<p class='error'>Please choose a dessert and a quantity of at least 1.</p>";
    } else {
        $row   = $result->fetch_assoc();
        $total = $row['price'] * $qty;

        $sql = "INSERT INTO orders (user_id, dessert_id, qty, total)
                VALUES ($user, $dessert, $qty, $total)";
        $conn->query($sql);
        $msg = "<p class='success'>Order saved! Total: $" . number_format($total, 2) . "</p>";
    }
}


$chosen = 0;
if (isset($_GET['dessert'])) {
    $chosen = (int) $_GET['dessert'];
}


$sql = "SELECT orders.id, desserts.name, orders.qty, orders.total, orders.order_date
        FROM orders
        JOIN desserts ON orders.dessert_id = desserts.id
        WHERE orders.user_id = $user
        ORDER BY orders.id DESC";
$myorders = $conn->query($sql);

require "includes/header.php";
?>

<h2>Place an order</h2>

<?php echo $msg; ?>

<form method="post" action="order.php">
    <label for="dessert">Dessert</label>
    <select id="dessert" name="dessert">
        <?php
        $list = $conn->query("SELECT id, name, price FROM desserts ORDER BY name");
        while ($d = $list->fetch_assoc()) {
            $selected = "";
            if ($d['id'] == $chosen) {
                $selected = "selected";
            } ?>
            <option value="<?php echo $d['id']; ?>" <?php echo $selected; ?>>
                <?php echo htmlspecialchars($d['name']); ?> - $<?php echo number_format($d['price'], 2); ?>
            </option>
        <?php } ?>
    </select>

    <label for="qty">Quantity</label>
    <input type="number" id="qty" name="qty" min="1" value="1">

    <button type="submit" name="order-btn">Place order</button>
</form>

<h2>My orders</h2>
<p><?php echo $myorders->num_rows; ?> orders.</p>

<div class="table-wrap">
<table>
    <tr><th>#</th><th>Dessert</th><th>Qty</th><th>Total</th><th>Date</th></tr>
    <?php while ($row = $myorders->fetch_assoc()) { ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo htmlspecialchars($row['name']); ?></td>
        <td><?php echo $row['qty']; ?></td>
        <td>$<?php echo number_format($row['total'], 2); ?></td>
        <td><?php echo $row['order_date']; ?></td>
    </tr>
    <?php } ?>
</table>
</div>

<?php require "includes/footer.php"; ?>
