<?php
include "navbar.php";

$user_id = $_SESSION['user_id'];
$book_id = $_GET['book_id'];

/* Submit review */
if(isset($_POST['submit']))
{
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];

    mysqli_query($conn,
    "INSERT INTO book_reviews(user_id, book_id, rating, comment)
     VALUES('$user_id','$book_id','$rating','$comment')");
}

/* Get reviews */
$reviews = mysqli_query($conn,
"SELECT r.*, u.name 
 FROM book_reviews r
 JOIN users u ON r.user_id = u.id
 WHERE book_id='$book_id'
 ORDER BY r.id DESC");

/* Average rating */
$avg = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT AVG(rating) as avg_rating FROM book_reviews WHERE book_id='$book_id'"))['avg_rating'];
?>

<div class="container mt-4">

<h3>💬 Book Reviews</h3>

<h5>⭐ Average Rating: <?php echo round($avg,1); ?>/5</h5>

<!-- REVIEW FORM -->
<form method="POST" class="mt-3">

<select name="rating" class="form-control" required>
    <option value="">Select Rating</option>
    <option value="1">⭐</option>
    <option value="2">⭐⭐</option>
    <option value="3">⭐⭐⭐</option>
    <option value="4">⭐⭐⭐⭐</option>
    <option value="5">⭐⭐⭐⭐⭐</option>
</select>

<br>

<textarea name="comment" class="form-control" placeholder="Write comment..." required></textarea>

<br>

<button class="btn btn-primary" name="submit">Submit Review</button>

</form>

<hr>

<!-- DISPLAY REVIEWS -->
<?php while($row = mysqli_fetch_assoc($reviews)) { ?>

<div class="card p-3 mb-2">

    <b><?php echo $row['name']; ?></b><br>

    ⭐ Rating: <?php echo str_repeat("⭐",$row['rating']); ?><br>

    <p><?php echo $row['comment']; ?></p>

</div>

<?php } ?>

</div>