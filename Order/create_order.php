
<?php
$conn = new mysqli("localhost", "root", "", "online_bookstoredb");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Fetch customers and books
$customers = $conn->query("SELECT id, name FROM customers");
$books = $conn->query("SELECT id, title, price FROM books");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_id = (int)$_POST['customer_id'];
    $book_ids = isset($_POST['book_id']) ? $_POST['book_id'] : [];
    $quantities = isset($_POST['quantity']) ? $_POST['quantity'] : [];

    $conn->begin_transaction();
    try {
        // Insert order
        $conn->query("INSERT INTO orders (customer_id) VALUES ($customer_id)");
        $order_id = $conn->insert_id;

        // Insert order details
        foreach ($book_ids as $i => $book_id) {
            $book_id = (int)$book_id;
            $qty = (int)$quantities[$i];
            $book = $conn->query("SELECT price FROM books WHERE id=$book_id")->fetch_assoc();
            $price = $book['price'];
            $conn->query("INSERT INTO order_details (order_id, book_id, quantity, price) VALUES ($order_id, $book_id, $qty, $price)");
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
        <h2>Place Order</h2>
    </div>
    <div class="card-body">
        <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <form method="post">
            <div class="form-group">
                <label>Customer:</label>
                <select name="customer_id" class="form-control" required>
                    <?php while($c = $customers->fetch_assoc()): ?>
                        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Books:</label>
                <?php while($b = $books->fetch_assoc()): ?>
                    <div>
                        <input type="checkbox" name="book_id[]" value="<?= $b['id'] ?>">
                        <?= htmlspecialchars($b['title']) ?> ($<?= $b['price'] ?>)
                        <input type="number" name="quantity[]" min="1" value="1">
                    </div>
                <?php endwhile; ?>
            </div>
            <button type="submit" class="btn btn-success">Place Order</button>
            <a href="index.php" class="btn btn-secondary">Back</a>
        </form>
    </div>
</div>