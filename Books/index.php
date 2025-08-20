<?php
// Connect to database
$conn = new mysqli("localhost", "root", "", "online_bookstoredb");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch books with authors
$sql = "SELECT b.*, 
               GROUP_CONCAT(a.name SEPARATOR ', ') AS authors
        FROM books b
        LEFT JOIN book_authors ba ON b.id = ba.book_id
        LEFT JOIN authors a ON ba.author_id = a.id
        GROUP BY b.id";
$result = $conn->query($sql);

include '../header.php';
?>

<div class="card">
    <div class="card-header">
        <h2>Book</h2>
    </div>
    <div class="card-body">
        <a href="create_book.php" class="btn btn-success btn-sm">Add New Book</a>
        <br/><br/>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="thead-light">
                    <tr>
                        <th>No.</th>
                        <th>Title</th>
                        <th>Authors</th>
                        <th>ISBN</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $no = 1;
                if ($result->num_rows > 0) {
                    while($item = $result->fetch_assoc()) {
                        echo "<tr>
                            <td>{$no}</td>
                            <td>{$item['title']}</td>
                            <td>".htmlspecialchars($item['authors'])."</td>
                            <td>{$item['isbn']}</td>
                            <td>{$item['price']}</td>
                            <td>
                                 
                                <a href='edit.php?id={$item['id']}' class='btn btn-primary btn-sm'>Edit</a>
                                <a href='delete.php?id={$item['id']}' class='btn btn-danger btn-sm' onclick=\"return confirm('Confirm delete?')\">Delete</a>
                            </td>
                        </tr>";
                        $no++;
                    }
                } else {
                    echo "<tr><td colspan='6'>No books found.</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
