<?php
session_start();
include "../config/db.php";

/* LOGIN CHECK */
if(!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$search = $_GET['search'] ?? "";

/* QUERY */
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

<!DOCTYPE html>
<html>
<head>
    <title>Search Books</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            font-family:Arial;
            background:#f4f4f4;
        }

        .container{
            margin-top:80px;
        }

        .search-box{
            width:100%;
            padding:10px;
            border-radius:5px;
            border:1px solid #ccc;
        }
    </style>
</head>

<body>

<!-- ✅ NAVBAR -->
<?php include "navbar.php"; ?>

<div class="container">

    <h2>📚 Search Books</h2>

    <!-- LIVE SEARCH INPUT -->
    <input type="text" id="searchBox"
           class="search-box"
           placeholder="Type h → ha → har..."
           value="<?php echo $search; ?>">

    <br><br>

    <!-- RESULTS -->
    <div id="tableData">
        <?php include "search_table.php"; ?>
    </div>

</div>

<script>
document.getElementById("searchBox").addEventListener("keyup", function(){

    let q = this.value;

    let xhr = new XMLHttpRequest();
    xhr.open("GET", "search_table.php?search=" + q, true);

    xhr.onload = function(){
        document.getElementById("tableData").innerHTML = this.responseText;
    };

    xhr.send();
});
</script>

</body>
</html>