 
<?php
$conn = new mysqli("localhost", "root", "", "online_bookstoredb");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$id = (int)$_GET['id'];

if ($id) {
    $conn->begin_transaction();
    try {
        $conn->query("DELETE FROM book_authors WHERE author_id=$id");
        $conn->query("DELETE FROM authors WHERE id=$id");
        $conn->commit();
        header("Location: index.php");
        exit;
    } catch (Exception $e) {
        $conn->rollback();
        $error = "Error: " . $e->getMessage();
    }
}

include '../header.php';
?>

<div class="card">
    <div class="card-header">
        <h2>Delete Author</h2>
    </div>
    <div class="card-body">
        <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <a href="index.php" class="btn btn-secondary">Back</a>
    </div>
</div>