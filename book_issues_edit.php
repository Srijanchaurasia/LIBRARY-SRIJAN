<?php
session_start();
require_once 'dv.php';
if (!isset($_SESSION['userid'])) { header("Location: login.php"); exit(); }

if (!isset($_GET['id'])) { header("Location: book_issues_list.php"); exit(); }
$id = (int)$_GET['id'];
$issue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM book_issues WHERE id=$id"));
if (!$issue) { header("Location: book_issues_list.php"); exit(); }

$errors = [];
$student_id = $issue['student_id'];
$book_id = $issue['book_id'];
$issue_date = date('Y-m-d', strtotime($issue['issue_date']));
$return_date = $issue['return_date'] ? date('Y-m-d', strtotime($issue['return_date'])) : '';
$issue_status = $issue['issue_status'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id'];
    $book_id = $_POST['book_id'];
    $issue_date = $_POST['issue_date'];
    $return_date = $_POST['return_date'];
    $issue_status = $_POST['issue_status'];

    if (empty($student_id)) $errors['student_id'] = "Student required";
    if (empty($book_id)) $errors['book_id'] = "Book required";
    if (empty($issue_date)) $errors['issue_date'] = "Issue date required";

    if (empty($errors)) {
        $sql = "UPDATE book_issues SET 
                    student_id='$student_id', 
                    book_id='$book_id',
                    issue_date='$issue_date',
                    return_date='$return_date',
                    issue_status='$issue_status',
                    updated_at=NOW()
                WHERE id=$id";
        if (mysqli_query($conn, $sql)) {
             if ($_POST['issue_status'] === 'Y' && $issue['issue_status'] !== 'Y') {
                mysqli_query($conn, "UPDATE books SET quantity_in_stock = quantity_in_stock + 1 WHERE id = $book_id");
            }
            $_SESSION['msg'] = 'updated';
            header("Location: issue_book_list.php");
            exit();
        } else {
            $errors['general'] = "DB Error: " . mysqli_error($conn);
        }
    }
}

$students = mysqli_fetch_all(mysqli_query($conn, "SELECT id,name FROM students"), MYSQLI_ASSOC);
$books = mysqli_fetch_all(mysqli_query($conn, "SELECT id,name FROM books"), MYSQLI_ASSOC);

?>
<?php include("sidebar.php"); ?>
<div id="content">
<div class="midde_cont">
<div class="container-fluid">
<div class="card">
<div class="card-header">Edit Book Issue</div>
<div class="card-body">
<?php if (!empty($errors['general'])) echo "<div class='alert alert-danger'>{$errors['general']}</div>"; ?>
<form method="POST">
    <!-- Same form fields as Add page -->
    <!-- (Reuse form with prefilled values) -->
    <div class="form-group">
        <label>Student</label>
        <select name="student_id" class="form-control">
            <option value="">--Select--</option>
            <?php foreach($students as $s): ?>
                <option value="<?= $s['id'] ?>" <?= $student_id==$s['id']?'selected':'' ?>><?= $s['name'] ?></option>
            <?php endforeach; ?>
        </select>
        <small class="text-danger"><?= $errors['student_id'] ?? '' ?></small>
    </div>
    <div class="form-group">
        <label>Book</label>
        <select name="book_id" class="form-control">
            <option value="">--Select--</option>
            <?php foreach($books as $b): ?>
                <option value="<?= $b['id'] ?>" <?= $book_id==$b['id']?'selected':'' ?>><?= $b['name'] ?></option>
            <?php endforeach; ?>
        </select>
        <small class="text-danger"><?= $errors['book_id'] ?? '' ?></small>
    </div>
    <div class="form-group">
        <label>Issue Date</label>
        <input type="date" name="issue_date" class="form-control" value="<?= $issue_date ?>">
        <small class="text-danger"><?= $errors['issue_date'] ?? '' ?></small>
    </div>
    <div class="form-group">
        <label>Return Date</label>
        <input type="date" name="return_date" class="form-control" value="<?= $return_date ?>">
    </div>
    <div class="form-group">
        <label>Status</label>
        <select name="issue_status" class="form-control">
            <option value="">--Select--</option>
            <option value="Y" <?= $issue_status=='Y'?'selected':'' ?>>Returned</option>
            <option value="N" <?= $issue_status=='N'?'selected':'' ?>>Issued</option>
        </select>
    </div>
    <button class="btn btn-primary" type="submit">Update Issue</button>
</form>
</div>
</div>
</div>
</div>
</div>
