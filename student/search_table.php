<?php
include "../config/db.php";

$search = $_GET['search'] ?? "";

if($search != "") {
    $query = "SELECT * FROM books 
              WHERE title LIKE '%$search%' 
              OR author LIKE '%$search%' 
              OR category LIKE '%$search%'";
} else {
    $query = "SELECT * FROM books";
}

$result = mysqli_query($conn, $query);
?>

<table class="table table-bordered table-hover">

    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Author</th>
            <th>Category</th>
            <th>ISBN</th>
            <th>Total Copies</th>
            <th>Available</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>

    <?php if(mysqli_num_rows($result) > 0) { ?>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>

        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['title']; ?></td>

            <td><?php echo $row['author']; ?></td>
            <td><?php echo $row['category']; ?></td>
            <td><?php echo $row['isbn']; ?></td>
            <td><?php echo $row['total_copies']; ?></td>
            <td><?php echo $row['available_copies']; ?></td>

            <td>
                <?php if($row['available_copies'] > 0) { ?>
                    <a href="borrow_book.php?id=<?php echo $row['id']; ?>"
                       class="btn btn-success btn-sm">
                       Borrow
                    </a>
                <?php } else { ?>
                    <button class="btn btn-secondary btn-sm" disabled>
                        Not Available
                    </button>
                <?php } ?>
            </td>
        </tr>

        <?php } ?>

    <?php } else { ?>

        <tr>
            <td colspan="8" class="text-center text-danger">
                No books found ❌
            </td>
        </tr>

    <?php } ?>

    </tbody>

</table>