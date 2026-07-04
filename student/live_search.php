<?php
include "../config/db.php";

$search = $_POST['search'] ?? "";

$sql = "SELECT * FROM books 
        WHERE title LIKE '%$search%' 
        OR author LIKE '%$search%' 
        OR category LIKE '%$search%'";

$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0)
{
    while($row = mysqli_fetch_assoc($result))
    {
        echo "
        <tr>
            <td>{$row['id']}</td>
            <td>{$row['title']}</td>
            <td>{$row['author']}</td>
            <td>{$row['category']}</td>
            <td>{$row['isbn']}</td>
            <td>{$row['total_copies']}</td>
            <td>{$row['available_copies']}</td>
            <td>
                <a href='borrow_book.php?id={$row['id']}' class='btn btn-success btn-sm'>
                    Borrow
                </a>
            </td>
        </tr>";
    }
}
else
{
    echo "<tr><td colspan='8' class='text-center text-danger'>❌ No Books Found</td></tr>";
}
?>