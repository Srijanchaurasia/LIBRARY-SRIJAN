<?php
session_start();
require_once 'dv.php';

if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit();
}

$errors = [];
$name = $email = $phone = $branch = $year = $semester = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $branch = $_POST['branch'] ?? '';
    $year = $_POST['year'] ?? '';
    $semester = $_POST['semester'] ?? '';

    // Validation
    if (empty($name)) $errors['name'] = "Name is required";
    if (empty($email)) $errors['email'] = "Email is required";
    if (empty($phone)) $errors['phone'] = "Phone number is required";
    if (empty($branch)) $errors['branch'] = "Branch is required";
    if (empty($year)) $errors['year'] = "Year is required";
    if (empty($semester)) $errors['semester'] = "Semester is required";

    if (empty($errors)) {
        $name = mysqli_real_escape_string($conn, $name);
        $email = mysqli_real_escape_string($conn, $email);
        $phone = mysqli_real_escape_string($conn, $phone);
        $branch = mysqli_real_escape_string($conn, $branch);
        $year = mysqli_real_escape_string($conn, $year);
        $semester = mysqli_real_escape_string($conn, $semester);

        $sql = "INSERT INTO students (name, email, phone, branch, year, semester) 
                VALUES ('$name', '$email', '$phone', '$branch', '$year', '$semester')";

        if (mysqli_query($conn, $sql)) {
            $_SESSION['toast'] = "Student registered successfully!";
            header("Location: list.php");
            exit();
        } else {
            $errors['general'] = "Database error: " . mysqli_error($conn);
        }
    }
}
?>

<?php include("sidebar.php"); ?>
<?php include("header.php"); ?>
 <div id="content">
<div class="midde_cont">
   <div class="container-fluid">
      <div class="row justify-content-center">
         <div class="col-md-10 col-lg-10">
            <div class="card shadow">
               <div class="card-header py-3 px-4" style="background-color: #214162;">
                  <h5 class="mb-0 text-white"> Register New Student</h5>
               </div>
               <div class="card-body">
                  <?php if (!empty($errors['general'])): ?>
                     <div class="alert alert-danger"><?php echo $errors['general']; ?></div>
                  <?php endif; ?>

                  <form method="POST" action="">
                     <div class="form-group mb-3">
                        <label for="name">Full Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($name) ?>">
                        <?php if (!empty($errors['name'])): ?>
                           <small class="text-danger"><?= $errors['name']; ?></small>
                        <?php endif; ?>
                     </div>

                     <div class="form-group mb-3">
                        <label for="email">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($email) ?>">
                        <?php if (!empty($errors['email'])): ?>
                           <small class="text-danger"><?= $errors['email']; ?></small>
                        <?php endif; ?>
                     </div>

                     <div class="form-group mb-3">
                        <label for="phone">Phone Number</label>
                        <input type="text" class="form-control" id="phone" name="phone" value="<?= htmlspecialchars($phone) ?>">
                        <?php if (!empty($errors['phone'])): ?>
                           <small class="text-danger"><?= $errors['phone']; ?></small>
                        <?php endif; ?>
                     </div>

                     <div class="form-group mb-4">
                        <label for="branch">Branch</label>
                        <select class="form-control" id="branch" name="branch">
                           <option value="">-- Select Branch --</option>
                           <option value="CSE" <?= $branch == 'CSE' ? 'selected' : '' ?>>Computer Science Engineering</option>
                           <option value="ECE" <?= $branch == 'ECE' ? 'selected' : '' ?>>Electronics & Communication</option>
                           <option value="ME" <?= $branch == 'ME' ? 'selected' : '' ?>>Mechanical Engineering</option>
                           <option value="CE" <?= $branch == 'CE' ? 'selected' : '' ?>>Civil Engineering</option>
                           <option value="EEE" <?= $branch == 'EEE' ? 'selected' : '' ?>>Electrical & Electronics</option>
                           <option value="IT" <?= $branch == 'IT' ? 'selected' : '' ?>>Information Technology</option>
                        </select>
                        <?php if (!empty($errors['branch'])): ?>
                           <small class="text-danger"><?= $errors['branch']; ?></small>
                        <?php endif; ?>
                     </div>

                     <div class="form-group mb-4">
                        <label for="year">Year</label>
                        <select class="form-control" id="year" name="year">
                           <option value="">-- Select Year --</option>
                           <option value="1" <?= $year == '1' ? 'selected' : '' ?>>1st Year</option>
                           <option value="2" <?= $year == '2' ? 'selected' : '' ?>>2nd Year</option>
                           <option value="3" <?= $year == '3' ? 'selected' : '' ?>>3rd Year</option>
                        </select>
                        <?php if (!empty($errors['year'])): ?>
                           <small class="text-danger"><?= $errors['year']; ?></small>
                        <?php endif; ?>
                     </div>

                     <div class="form-group mb-4">
                        <label for="semester">Semester</label>
                        <select class="form-control" id="semester" name="semester">
                           <option value="">-- Select Semester --</option>
                           <option value="1" <?= $semester == '1' ? 'selected' : '' ?>>Semester 1</option>
                           <option value="2" <?= $semester == '2' ? 'selected' : '' ?>>Semester 2</option>
                           <option value="3" <?= $semester == '3' ? 'selected' : '' ?>>Semester 3</option>
                           <option value="4" <?= $semester == '4' ? 'selected' : '' ?>>Semester 4</option>
                           <option value="5" <?= $semester == '5' ? 'selected' : '' ?>>Semester 5</option>
                           <option value="6" <?= $semester == '6' ? 'selected' : '' ?>>Semester 6</option>
                        </select>
                        <?php if (!empty($errors['semester'])): ?>
                           <small class="text-danger"><?= $errors['semester']; ?></small>
                        <?php endif; ?>
                     </div>

                     <button type="submit" class="btn btn-primary w-100">Register Student</button>
                  </form>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
</div>