<?php
 
$conn = new mysqli("localhost", "root", "", "online_bookstoredb");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$id = (int)$_GET['id'];
$sql = "SELECT o.*, c.name AS customer
        FROM orders o
        JOIN customers c ON o.customer_id = c.id
        WHERE o.id = $id";
$order = $conn->query($sql)->fetch_assoc();

$sql = "SELECT od.*, b.title
        FROM order_details od
        JOIN books b ON od.book_id = b.id
        WHERE od.order_id = $id";
$details = $conn->query($sql);

include '../header.php';
?>

<div class="card">
    <div class="card-header">
        <h2>Order Details</h2>
    </div>
    <div class="card-body">
        <?php if ($order): ?>
            <p><strong>Order ID:</strong> <?= $order['id'] ?></p>
            <p><strong>Customer:</strong> <?= htmlspecialchars($order['customer']) ?></p>
            <p><strong>Date:</strong> <?= $order['order_date'] ?></p>
            <h4>Books:</h4>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $grand_total = 0;
                while($item = $details->fetch_assoc()) {
                    $total = $item['quantity'] * $item['price'];
                    $grand_total += $total;
                    echo "<tr>
                        <td>".htmlspecialchars($item['title'])."</td>
                        <td>{$item['quantity']}</td>
                        <td>{$item['price']}</td>
                        <td>$total</td>
                    </tr>";
                }
                ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3">Grand Total</th>
                        <th><?= $grand_total ?></th>
                    </tr>
                </tfoot>
            </table>
            <a href="index.php" class="btn btn-secondary">Back</a>
        <?php else: ?>
            <div class="alert alert-danger">Order not found.</div>
        <?php endif; ?>
    </div>
</div>