<?php
 
$conn = new mysqli("localhost", "root", "", "online_bookstoredb");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$id = (int)$_GET['id'];

if ($id) {
    $sql = "DELETE FROM customers WHERE id=$id";
    if ($conn->query($sql)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Error: " . $conn->error;
    }
}

include '../header.php';
?>

<div class="card">
    <div class="card-header">
        <h2>Delete Customer</h2>
    </div>
    <div class="card-body">
        <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <a href="index.php" class="btn btn-secondary">Back</a>
    </div>
</div>