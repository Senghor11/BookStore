<?php
 
// Database connection
$host = 'localhost';
$db   = 'online_bookstoredb';
$user = 'root';
$pass = '';
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Fetch authors for dropdown
$authors = $conn->query("SELECT id, name FROM authors");

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title  = $conn->real_escape_string($_POST['title']);
    $isbn   = $conn->real_escape_string($_POST['isbn']);
    $price  = (float)$_POST['price'];
    $author_ids = isset($_POST['author_id']) ? $_POST['author_id'] : [];

    $conn->begin_transaction();
    try {
        // Insert book
        $sql = "INSERT INTO books (title, isbn, price) VALUES ('$title', '$isbn', $price)";
        if (!$conn->query($sql)) throw new Exception($conn->error);
        $book_id = $conn->insert_id;

        // Insert into book_authors
        foreach ($author_ids as $author_id) {
            $author_id = (int)$author_id;
            $sql = "INSERT INTO book_authors (book_id, author_id) VALUES ($book_id, $author_id)";
            if (!$conn->query($sql)) throw new Exception($conn->error);
        }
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
        <h2>Add New Book</h2>
    </div>
    <div class="card-body">
        <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <form method="post" action="">
            <div class="form-group">
                <label>Title:</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="form-group">
                <label>ISBN:</label>
                <input type="text" name="isbn" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Price:</label>
                <input type="number" step="0.01" name="price" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Authors:</label>
                <select name="author_id[]" class="form-control" multiple required>
                    <?php while($a = $authors->fetch_assoc()): ?>
                        <option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['name']) ?></option>
                    <?php endwhile; ?>
                </select>
                <small>Hold Ctrl (Windows) or Command (Mac) to select multiple authors.</small>
            </div>
            <button type="submit" class="btn btn-success">Create Book</button>
            <a href="index.php" class="btn btn-secondary">Back</a>
        </form>
    </div>
</div>