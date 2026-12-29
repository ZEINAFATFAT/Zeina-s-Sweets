<?php
require "includes/db.php";


if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

$msg = "";


if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    if ($conn->query("DELETE FROM desserts WHERE id = $id") === TRUE) {
        $msg = "<p class='success'>Dessert deleted.</p>";
    } else {
        $msg = "<p class='error'>Cannot delete: customers already ordered this dessert.</p>";
    }
}

if (isset($_POST['add-btn'])) {
    $cat   = (int) $_POST['category'];
    $name  = trim($_POST['name']);
    $desc  = trim($_POST['description']);
    $price = (float) $_POST['price'];
    $image = trim($_POST['image']);

    if (empty($name) || $price <= 0) {
        $msg = "<p class='error'>Name is required and the price must be more than 0.</p>";
    } else {
        if (empty($image)) {
            $image = "default.jpg";
        }
        $name  = $conn->real_escape_string($name);
        $desc  = $conn->real_escape_string($desc);
        $image = $conn->real_escape_string($image);

        $sql = "INSERT INTO desserts (category_id, name, description, price, image)
                VALUES ($cat, '$name', '$desc', $price, '$image')";
        if ($conn->query($sql) === TRUE) {
            $msg = "<p class='success'>Dessert added.</p>";
        } else {
            $msg = "<p class='error'>Error: " . $conn->error . "</p>";
        }
    }
}

$categories = $conn->query("SELECT * FROM categories ORDER BY name");

$desserts = $conn->query("SELECT desserts.id, desserts.name, desserts.price, categories.name AS category
                          FROM desserts
                          JOIN categories ON desserts.category_id = categories.id
                          ORDER BY desserts.id");

$users = $conn->query("SELECT id, name, email, role FROM users ORDER BY id");

$n_orders = $conn->query("SELECT id FROM orders")->num_rows;

require "includes/header.php";
?>

<h2>Admin dashboard</h2>
<?php echo $msg; ?>

<div class="stats">
    <div class="stat"><div class="number"><?php echo $desserts->num_rows; ?></div>Desserts</div>
    <div class="stat"><div class="number"><?php echo $users->num_rows; ?></div>Users</div>
    <div class="stat"><div class="number"><?php echo $n_orders; ?></div>Orders</div>
</div>

<h2>Add a dessert</h2>
<form method="post" action="admin.php">
    <label for="category">Category</label>
    <select id="category" name="category">
        <?php while ($c = $categories->fetch_assoc()) { ?>
            <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
        <?php } ?>
    </select>

    <label for="name">Name</label>
    <input type="text" id="name" name="name">

    <label for="description">Description</label>
    <input type="text" id="description" name="description">

    <label for="price">Price (USD)</label>
    <input type="number" id="price" name="price" step="0.01" min="0">

    <label for="image">Image file name (the file must be in the images folder)</label>
    <input type="text" id="image" name="image" placeholder="example: tiramisu.jpg">

    <button type="submit" name="add-btn">Add dessert</button>
</form>


<h2>All desserts</h2>
<div class="table-wrap">
<table>
    <tr><th>#</th><th>Name</th><th>Category</th><th>Price</th><th>Action</th></tr>
    <?php while ($row = $desserts->fetch_assoc()) { ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo htmlspecialchars($row['name']); ?></td>
        <td><?php echo htmlspecialchars($row['category']); ?></td>
        <td>$<?php echo number_format($row['price'], 2); ?></td>
        <td>
            <a class="btn btn-small btn-red" href="admin.php?delete=<?php echo $row['id']; ?>"
               onclick="return confirm('Delete this dessert?')">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>
</div>
<h2>Users</h2>
<div class="table-wrap">
<table>
    <tr><th>#</th><th>Name</th><th>Email</th><th>Role</th></tr>
    <?php while ($row = $users->fetch_assoc()) { ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo htmlspecialchars($row['name']); ?></td>
        <td><?php echo htmlspecialchars($row['email']); ?></td>
        <td><?php echo $row['role']; ?></td>
    </tr>
    <?php } ?>
</table>
</div>

<?php require "includes/footer.php"; ?>