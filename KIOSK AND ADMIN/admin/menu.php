<?php
include 'config.php';
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// ito yung mag  Handle pag nag add nang product
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $stmt = $conn->prepare("INSERT INTO products (name, price, category, stock) VALUES (?, ?, ?, 0)");
    $stmt->bind_param("sds", $name, $price, $category);
    $stmt->execute();
    $stmt->close();
}

// ito taga handle pag mag de delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

// Handle edit
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $stmt = $conn->prepare("UPDATE products SET name = ?, price = ?, category = ? WHERE id = ?");
    $stmt->bind_param("sdsi", $name, $price, $category, $id);
    $stmt->execute();
    $stmt->close();
}

// dito pag nag  Fetch nang products
$result = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Menu Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Menu Management</h2>
    <a href="dashboard.php">Back to Dashboard</a>

    <h3>Add Product</h3>
    <form method="post">
        <input type="text" name="name" placeholder="Name" required>
        <input type="number" step="0.01" name="price" placeholder="Price" required>
        <select name="category" required>
            <option value="">Select Category</option>
            <option value="food">Food</option>
            <option value="drinks">Drinks</option>
            <option value="beverages">Beverages</option>
        </select>
        <div style="text-align: center;">
            <button type="submit" name="add">Add</button>
        </div>
    </form>

    <h3>Products</h3>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Price</th>
            <th>Category</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['price']; ?></td>
            <td><?php echo $row['category']; ?></td>
            <td style="text-align: center;">
                <form method="post" style="display:inline;">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    <input type="text" name="name" value="<?php echo $row['name']; ?>" required>
                    <input type="number" step="0.01" name="price" value="<?php echo $row['price']; ?>" required>
                    <select name="category" required>
                        <option value="food" <?php if($row['category']=='food') echo 'selected'; ?>>Food</option>
                        <option value="drinks" <?php if($row['category']=='drinks') echo 'selected'; ?>>Drinks</option>
                        <option value="beverages" <?php if($row['category']=='beverages') echo 'selected'; ?>>Beverages</option>
                    </select>
                    <button type="submit" name="edit">Edit</button>
                </form>
                <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete?')" class="delete-link">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>