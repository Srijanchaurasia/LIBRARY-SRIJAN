<?php
session_start();
require_once 'dv.php';
if (!isset($_SESSION['userid'])) { header("Location: login.php"); exit(); }

if (!isset($_GET['id'])) { header("Location: issue_book_list.php"); exit(); }

$id = (int)$_GET['id'];
mysqli_query($conn, "DELETE FROM book_issues WHERE id=$id");
$_SESSION['msg'] = 'deleted';
header("Location: issue_book_list.php");
exit();
?>