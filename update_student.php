<?php
require_once 'dv.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $branch = $_POST['branch'];
    $year = $_POST['year'];
    $semester = $_POST['semester'];

    // Update query
    $query = "UPDATE students SET 
                name = '$name',
                email = '$email',
                phone = '$phone',
                branch = '$branch',
                year = '$year',
                semester = '$semester'
              WHERE id = $id";

    if (mysqli_query($conn, $query)) {
        $_SESSION['msg'] = 'updated';
        header("Location: list.php");
        exit();
    } else {
        echo "Update failed: " . mysqli_error($conn);
    }
}
