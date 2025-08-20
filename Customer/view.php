 
<?php
$conn = new mysqli("localhost", "root", "", "online_bookstoredb");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$id = (int)$_GET['id'];
$sql = "SELECT * FROM customers WHERE id = $id";
$result = $conn->query($sql);
$customer = $result->fetch_assoc();

include '../header.php';
?>

<div class="card">
    <div class="card-header">
        <h2>View Customer</h2>
    </div>
    <div class="card-body">
        <?php if ($customer): ?>
            <p><strong>ID:</strong> <?= $customer['id'] ?></p>
            <p><strong>Name:</strong> <?= htmlspecialchars($customer['name']) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($customer['email']) ?></p>
            <a href="index.php" class="btn btn-secondary">Back</a>
        <?php else: ?>
            <div class="alert alert-danger">Customer not found.</div>
        <?php endif; ?>
    </div>
</div>