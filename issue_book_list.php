<?php
session_start();
require_once 'dv.php';
if (!isset($_SESSION['userid'])) { header("Location: login.php"); exit(); }

$query = "SELECT bi.*, s.name as student_name, b.name as book_name 
          FROM book_issues bi
          LEFT JOIN students s ON bi.student_id = s.id
          LEFT JOIN books b ON bi.book_id = b.id
          ORDER BY bi.id DESC";
$result = mysqli_query($conn, $query);
$issues = mysqli_fetch_all($result, MYSQLI_ASSOC);

include("sidebar.php");
include("header.php");
?>
<div id="content">
<div class="midde_cont">
<div class="container-fluid">
<a href="book_issues_add.php" class="btn btn-primary mb-2">+ Add Book Issue</a>
<table class="table table-bordered">
<thead>
<tr>
    <th>#</th>
    <th>Student</th>
    <th>Book</th>
    <th>Issue Date</th>
    <th>Return Date</th>
    <th>Status</th>
    <th>Action</th>
</tr>
</thead>
<tbody>
<?php foreach ($issues as $i => $row): ?>
<tr>
    <td><?= $i+1 ?></td>
    <td><?= htmlspecialchars($row['student_name']) ?></td>
    <td><?= htmlspecialchars($row['book_name']) ?></td>
    <td><?= $row['issue_date'] ?></td>
    <td><?= $row['return_date'] ?></td>
    <td><?= $row['issue_status'] == 'Y' ? 'Returned' : 'Issued' ?></td>
    <td>
        <a href="book_issues_edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="book_issues_delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this record?')" class="btn btn-danger btn-sm">Delete</a>
    </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
</div>
</div>
