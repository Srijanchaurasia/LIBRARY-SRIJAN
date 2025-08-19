<?php
require_once 'dv.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $name = trim($_POST['name']);
   

    // Update query
    $query = "UPDATE categories SET 
                name = '$name'
               
              WHERE id = $id";

    if (mysqli_query($conn, $query)) {
        $_SESSION['msg'] = 'updated';
        header("Location:category_list.php");
        exit();
    } else {
        echo "Update failed: " . mysqli_error($conn);
    }
}
