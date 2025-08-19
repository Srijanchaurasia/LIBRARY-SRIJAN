<?php
include 'dv.php';
$id = $_GET['id'];
$query = "DELETE FROM categories WHERE id=$id";
if (mysqli_query($conn, $query)) {
    $_SESSION['msg'] = 'deleted';
    header("Location: category_list.php");
    exit();
} else {
    echo "Delete failed: " . mysqli_error($conn);
}
