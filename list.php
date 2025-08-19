<?php
session_start();
require_once 'dv.php';

if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit();
}
?>

<?php include("sidebar.php"); ?>
<?php include("header.php"); ?>

<div id="content">
    <div class="midde_cont">
        <a href="add.php" class = "btn-primary mb-2"> + add new student</a>
        <div style="padding:10px;background:#214162;">
            <h2 class="text-white">Student List</h2>
        </div>
        <div class="container-fluid">
            <div class="row justify-content-center">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Branch</th>
                            <th>Year</th>
                            <th>Semester</th>
                            <th>Contact</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT * FROM students";
                        $result = mysqli_query($conn, $query);
                        $students = mysqli_fetch_all($result, MYSQLI_ASSOC);
                        $i = 1;

                        if (!empty($students)) {
                            foreach ($students as $row) {
                        ?>
                                <tr>
                                    <td><?= $i++; ?></td>
                                    <td><?= htmlspecialchars($row['name']); ?></td>
                                    <td><?= htmlspecialchars($row['email']); ?></td>
                                    <td><?= htmlspecialchars($row['branch']); ?></td>
                                    <td><?= htmlspecialchars($row['year']); ?></td>
                                    <td><?= htmlspecialchars($row['semester']); ?></td>
                                    <td><?= htmlspecialchars($row['phone']); ?></td>
                                    <td>
                                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">Edit</a>
                                        <a href="delete_student.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                                    </td>
                                </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='8'>No students found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>