<?php
include 'config.php';
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $stock = $_POST['stock'];
    $stmt = $conn->prepare("INSERT INTO products (name, price, category, stock) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sdsi", $name, $price, $category, $stock);
    $stmt->execute();
    $stmt->close();
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $stock = $_POST['stock'];
    $stmt = $conn->prepare("UPDATE products SET name = ?, price = ?, category = ?, stock = ? WHERE id = ?");
    $stmt->bind_param("sdsii", $name, $price, $category, $stock, $id);
    $stmt->execute();
    $stmt->close();
}
$result = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Inventory Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Inventory Management</h2>
    <a href="dashboard.php">Back to Dashboard</a>

    <div class="admin-container">
        <div>
            <h3>Add Product</h3>
            <form method="post">
                <input type="text" name="name" placeholder="Name" required>
                <input type="number" step="0.01" name="price" placeholder="Price" required>
                <input type="text" name="category" placeholder="Category" required>
                <input type="number" name="stock" placeholder="Stock" required>
                <div style="text-align: center;">
                    <button type="submit" name="add">Add</button>
                </div>
            </form>
        </div>

        <div>
            <h3>Products</h3>
            <table border="1">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Price</th>
            <th>Category</th>
            <th>Stock</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['price']; ?></td>
            <td><?php echo $row['category']; ?></td>
            <td><?php echo $row['stock']; ?></td>
            <td style="text-align: center;">
                <form method="post" style="display:inline;">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    <input type="text" name="name" value="<?php echo $row['name']; ?>" required>
                    <input type="number" step="0.01" name="price" value="<?php echo $row['price']; ?>" required>
                    <input type="text" name="category" value="<?php echo $row['category']; ?>" required>
                    <input type="number" name="stock" value="<?php echo $row['stock']; ?>" required>
                    <button type="submit" name="edit">Edit</button>
                </form>
                <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete?')" class="delete-link">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
        </div>
    </div>
</body>
</html>