<?php
 
$conn = new mysqli("localhost", "root", "", "online_bookstoredb");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$sql = "SELECT o.id, o.order_date, c.name AS customer
        FROM orders o
        JOIN customers c ON o.customer_id = c.id
        ORDER BY o.order_date DESC";
$result = $conn->query($sql);

include '../header.php';
?>

<div class="card">
    <div class="card-header">
        <h2>Orders</h2>
    </div>
    <div class="card-body">
        <a href="create_order.php" class="btn btn-success btn-sm">Place New Order</a>
        <br/><br/>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="thead-light">
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while($item = $result->fetch_assoc()) {
                        echo "<tr>
                            <td>{$item['id']}</td>
                            <td>".htmlspecialchars($item['customer'])."</td>
                            <td>{$item['order_date']}</td>
                            <td>
                                <a href='view.php?id={$item['id']}' class='btn btn-info btn-sm'>View</a>
                                <a href='delete.php?id={$item['id']}' class='btn btn-danger btn-sm' onclick=\"return confirm('Delete this order?')\">Delete</a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No orders found.</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>