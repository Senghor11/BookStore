<?php
 
$conn = new mysqli("localhost", "root", "", "online_bookstoredb");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$sql = "SELECT id, name, email FROM customers";
$result = $conn->query($sql);

include '../header.php';
?>

<div class="card">
    <div class="card-header">
        <h2>Customers</h2>
    </div>
    <div class="card-body">
        <a href="create_customer.php" class="btn btn-success btn-sm">Add New Customer</a>
        <br/><br/>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="thead-light">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while($item = $result->fetch_assoc()) {
                        echo "<tr>
                            <td>{$item['id']}</td>
                            <td>".htmlspecialchars($item['name'])."</td>
                            <td>".htmlspecialchars($item['email'])."</td>
                            <td>
                                
                                <a href='edit.php?id={$item['id']}' class='btn btn-primary btn-sm'>Edit</a>
                                <a href='delete.php?id={$item['id']}' class='btn btn-danger btn-sm' onclick=\"return confirm('Delete this customer?')\">Delete</a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No customers found.</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>