<?php
session_start();
require_once 'dv.php';

if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit();
}

$errors = [];
$student_id = $book_id = $issue_date = $return_date = $issue_status = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id'];
    $book_id = $_POST['book_id'];
    $issue_date = $_POST['issue_date'];
    $return_date = $_POST['return_date'] ?? null;
    $issue_status = $_POST['issue_status'] ?? null;

    // Validation
    if (empty($student_id)) $errors['student_id'] = "Student is required";
    if (empty($book_id)) $errors['book_id'] = "Book is required";
    if (empty($issue_date)) $errors['issue_date'] = "Issue date is required";

    if (empty($errors)) {
        // Escape and sanitize
        $student_id = mysqli_real_escape_string($conn, $student_id);
        $book_id = mysqli_real_escape_string($conn, $book_id);
        $issue_date = mysqli_real_escape_string($conn, $issue_date);
        $return_date = !empty($return_date) ? "'" . mysqli_real_escape_string($conn, $return_date) . "'" : 'NULL';
        $issue_status = !empty($issue_status) ? "'" . mysqli_real_escape_string($conn, $issue_status) . "'" : 'NULL';

        // Final query
        $sql = "INSERT INTO book_issues (student_id, book_id, issue_date, return_date, issue_status, created_at) 
                VALUES ('$student_id', '$book_id', '$issue_date', $return_date, $issue_status, NOW())";

        if (mysqli_query($conn, $sql)) {
            if ($_POST['issue_status'] === 'N') {
                mysqli_query($conn, "UPDATE books SET quantity_in_stock = quantity_in_stock - 1 WHERE id = '$book_id'");
            }
            $_SESSION['msg'] = 'added';
            header("Location: issue_book_list.php");
            exit();
        } else {
            $errors['general'] = "Database error: " . mysqli_error($conn);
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
      <div class="row justify-content-center">
         <div class="col-md-10 col-lg-10">
            <div class="card shadow">
               <div class="card-header py-3 px-4" style="background-color: #214162;">
                  <h5 class="mb-0 text-white">Issue Book</h5>
               </div>
               <div class="card-body">
                  <?php if (!empty($errors['general'])): ?>
                     <div class="alert alert-danger"><?php echo $errors['general']; ?></div>
                  <?php endif; ?>

                  <form method="POST" action="">
                     <div class="form-group mb-3">
                        <label>Student</label>
                        <select name="student_id" class="form-control">
                            <option value="">--Select--</option>
                            <?php foreach($students as $s): ?>
                                <option value="<?= $s['id'] ?>" <?= $student_id==$s['id']?'selected':'' ?>>
                                    <?= htmlspecialchars($s['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-danger"><?= $errors['student_id'] ?? '' ?></small>
                     </div>

                     <div class="form-group mb-3">
                         <label>Book</label>
                         <select name="book_id" class="form-control">
                             <option value="">--Select--</option>
                             <?php foreach($books as $b): ?>
                                 <option value="<?= $b['id'] ?>" <?= $book_id==$b['id']?'selected':'' ?>>
                                     <?= htmlspecialchars($b['name']) ?>
                                 </option>
                             <?php endforeach; ?>
                         </select>
                         <small class="text-danger"><?= $errors['book_id'] ?? '' ?></small>
                     </div>

                     <div class="form-group mb-3">
                         <label>Issue Date</label>
                         <input type="date" name="issue_date" class="form-control" value="<?= $issue_date ?>">
                         <small class="text-danger"><?= $errors['issue_date'] ?? '' ?></small>
                     </div>

                     <div class="form-group mb-3">
                         <label>Return Date</label>
                         <input type="date" name="return_date" class="form-control" value="<?= $return_date ?>">
                     </div>

                     <div class="form-group mb-4">
                        <label>Status</label>
                        <select name="issue_status" class="form-control">
                            <option value="">--Select--</option>
                            <option value="Y" <?= $issue_status=='Y'?'selected':'' ?>>Returned</option>
                            <option value="N" <?= $issue_status=='N'?'selected':'' ?>>Issued</option>
                        </select>
                     </div>

                     <button type="submit" class="btn btn-primary w-100">Issue Book</button>
                  </form>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
</div>
