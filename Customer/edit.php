 
<?php
$conn = new mysqli("localhost", "root", "", "online_bookstoredb");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$id = (int)$_GET['id'];
$sql = "SELECT * FROM customers WHERE id = $id";
$result = $conn->query($sql);
$customer = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    if ($name && $email) {
        $sql = "UPDATE customers SET name='$name', email='$email' WHERE id=$id";
        if ($conn->query($sql)) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Error: " . $conn->error;
        }
    } else {
        $error = "Name and Email required.";
    }
}

include '../header.php';
?>

<div class="card">
    <div class="card-header">
        <h2>Edit Customer</h2>
    </div>
    <div class="card-body">
        <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <?php if ($customer): ?>
        <form method="post">
            <div class="form-group">
                <label>Name:</label>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($customer['name']) ?>" required>
            </div>
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($customer['email']) ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Update Customer</button>
            <a href="index.php" class="btn btn-secondary">Back</a>
        </form>
        <?php else: ?>
            <div class="alert alert-danger">Customer not found.</div>
        <?php endif; ?>
    </div>
</div>