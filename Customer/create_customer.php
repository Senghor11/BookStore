<?php
 
$conn = new mysqli("localhost", "root", "", "online_bookstoredb");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    if ($name && $email) {
        $sql = "INSERT INTO customers (name, email) VALUES ('$name', '$email')";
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
        <h2>Add New Customer</h2>
    </div>
    <div class="card-body">
        <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <form method="post">
            <div class="form-group">
                <label>Name:</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success">Create Customer</button>
            <a href="index.php" class="btn btn-secondary">Back</a>
        </form>
    </div>
</div>