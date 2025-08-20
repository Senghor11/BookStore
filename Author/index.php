<?php
// Connect to database
$conn = new mysqli("localhost", "root", "", "online_bookstoredb");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch authors
$sql = "SELECT id, name FROM authors";
$result = $conn->query($sql);

include '../header.php';
?>

<div class="card">
    <div class="card-header">
        <h2>Authors</h2>
    </div>
    <div class="card-body">
        <a href="create_author.php" class="btn btn-success btn-sm">Add New Author</a>
        <br/><br/>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="thead-light">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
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
                            <td>
                                 
                                <a href='edit.php?id={$item['id']}' class='btn btn-primary btn-sm'>Edit</a>
                                <a href='delete.php?id={$item['id']}' class='btn btn-danger btn-sm' onclick=\"return confirm('Confirm delete?')\">Delete</a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='3'>No authors found.</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
