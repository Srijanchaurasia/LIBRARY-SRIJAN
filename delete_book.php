<?php
include 'dv.php';
$id = $_GET['id'];
$query = "DELETE FROM books WHERE id=$id";
if (mysqli_query($conn, $query)) {
    $_SESSION['msg'] = 'deleted';
    header("Location: book_list.php");
    exit();
} else {
    echo "Delete failed: " . mysqli_error($conn);
}
