 
<?php
$conn = new mysqli("localhost", "root", "", "online_bookstoredb");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$id = (int)$_GET['id'];
$sql = "SELECT * FROM authors WHERE id = $id";
$result = $conn->query($sql);
$author = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    if ($name) {
        $sql = "UPDATE authors SET name='$name' WHERE id=$id";
        if ($conn->query($sql)) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Error: " . $conn->error;
        }
    } else {
        $error = "Author name is required.";
    }
}

include '../header.php';
?>

<div class="card">
    <div class="card-header">
        <h2>Edit Author</h2>
    </div>
    <div class="card-body">
        <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <?php if ($author): ?>
        <form method="post" action="">
            <div class="form-group">
                <label>Name:</label>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($author['name']) ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Update Author</button>
            <a href="index.php" class="btn btn-secondary">Back</a>
        </form>
        <?php else: ?>
            <div class="alert alert-danger">Author not found.</div>
        <?php endif; ?>
    </div>
</div>