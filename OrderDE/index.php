<?php
$conn = new mysqli("localhost", "root", "", "online_bookstoredb");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Sales report for last 30 days (all books)
$sales_sql = "SELECT b.id, b.title, SUM(od.quantity) AS total_quantity, SUM(od.quantity * od.price) AS total_sales
              FROM books b
              JOIN order_details od ON b.id = od.book_id
              JOIN orders o ON od.order_id = o.id
              WHERE o.order_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)
              GROUP BY b.id
              ORDER BY total_sales DESC";
$sales_result = $conn->query($sales_sql);

// Top 5 best-selling books (from view)
$top_sql = "SELECT * FROM top_5_books";
$top_result = $conn->query($top_sql);

include '../header.php';
?>

<div class="card mb-4">
    <div class="card-header">
        <h2>Sales Report (Last 30 Days)</h2>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="thead-light">
                    <tr>
                        <th>Book ID</th>
                        <th>Title</th>
                        <th>Total Quantity Sold</th>
                        <th>Total Sales Amount</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                if ($sales_result && $sales_result->num_rows > 0) {
                    while($row = $sales_result->fetch_assoc()) {
                        echo "<tr>
                            <td>{$row['id']}</td>
                            <td>".htmlspecialchars($row['title'])."</td>
                            <td>{$row['total_quantity']}</td>
                            <td>{$row['total_sales']}</td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No sales data found.</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>Top 5 Best-Selling Books (Last 30 Days)</h2>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="thead-light">
                    <tr>
                        <th>Book ID</th>
                        <th>Title</th>
                        <th>Total Quantity Sold</th>
                        <th>Total Sales Amount</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                if ($top_result && $top_result->num_rows > 0) {
                    while($row = $top_result->fetch_assoc()) {
                        echo "<tr>
                            <td>{$row['id']}</td>
                            <td>".htmlspecialchars($row['title'])."</td>
                            <td>{$row['total_quantity_sold']}</td>
                            <td>{$row['total_sales']}</td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No top-selling books found.</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>