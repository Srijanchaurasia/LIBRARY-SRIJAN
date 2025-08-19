<?php
require_once 'dv.php';

$errors = [];
$id = $_GET['id'] ?? 0;

// Fetch student data
$query = "SELECT * FROM students WHERE id = $id";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) === 0) {
    die("Student not found.");
}

$data = mysqli_fetch_assoc($result);

// Assign variables for the form
$name = $data['name'];
$email = $data['email'];
$phone = $data['phone'];
$branch = $data['branch'];
$year = $data['year'];
$semester = $data['semester'];
?>

<?php include("sidebar.php"); ?>
<div id="content">
<div class="midde_cont mt-5">
   <div class="container-fluid">
      <div class="row justify-content-center">
         <div class="col-md-10 col-lg-10">
            <div class="card shadow">
               <?php
               if (isset($_SESSION['error'])) {
                  echo "<div class='alert alert-danger'>".$_SESSION['error']."</div>";
                  unset($_SESSION['error']);
                }
               ?>
               <div class="card-header py-3 px-4" style="background-color: #214162;">
                  <h5 class="mb-0 text-white"> Edit Student Information</h5>
               </div>
               <div class="card-body">
                  <form method="POST" action="update_student.php">
                     <input type="hidden" name="id" value="<?= $id ?>">

                     <div class="form-group mb-3">
                        <label for="name">Full Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($name) ?>">
                     </div>

                     <div class="form-group mb-3">
                        <label for="email">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($email) ?>">
                     </div>

                     <div class="form-group mb-3">
                        <label for="phone">Phone Number</label>
                        <input type="text" class="form-control" id="phone" name="phone" value="<?= htmlspecialchars($phone) ?>">
                     </div>

                     <div class="form-group mb-4">
                        <label for="branch">Branch</label>
                        <select class="form-control" id="branch" name="branch">
                           <option value="CSE" <?= $branch == 'CSE' ? 'selected' : '' ?>>Computer Science Engineering</option>
                           <option value="ECE" <?= $branch == 'ECE' ? 'selected' : '' ?>>Electronics & Communication</option>
                           <option value="ME" <?= $branch == 'ME' ? 'selected' : '' ?>>Mechanical Engineering</option>
                           <option value="CE" <?= $branch == 'CE' ? 'selected' : '' ?>>Civil Engineering</option>
                           <option value="EEE" <?= $branch == 'EEE' ? 'selected' : '' ?>>Electrical & Electronics</option>
                           <option value="IT" <?= $branch == 'IT' ? 'selected' : '' ?>>Information Technology</option>
                        </select>
                     </div>

                     <div class="form-group mb-4">
                        <label for="year">Year</label>
                        <select class="form-control" id="year" name="year">
                           <option value="1" <?= $year == '1' ? 'selected' : '' ?>>1st Year</option>
                           <option value="2" <?= $year == '2' ? 'selected' : '' ?>>2nd Year</option>
                           <option value="3" <?= $year == '3' ? 'selected' : '' ?>>3rd Year</option>
                           <option value="4" <?= $year == '4' ? 'selected' : '' ?>>4th Year</option>
                        </select>
                     </div>

                     <div class="form-group mb-4">
                        <label for="semester">Semester</label>
                        <select class="form-control" id="semester" name="semester">
                           <option value="1" <?= $semester == '1' ? 'selected' : '' ?>>Semester 1</option>
                           <option value="2" <?= $semester == '2' ? 'selected' : '' ?>>Semester 2</option>
                           <option value="3" <?= $semester == '3' ? 'selected' : '' ?>>Semester 3</option>
                           <option value="4" <?= $semester == '4' ? 'selected' : '' ?>>Semester 4</option>
                           <option value="5" <?= $semester == '5' ? 'selected' : '' ?>>Semester 5</option>
                           <option value="6" <?= $semester == '6' ? 'selected' : '' ?>>Semester 6</option>
                           <option value="7" <?= $semester == '7' ? 'selected' : '' ?>>Semester 7</option>
                           <option value="8" <?= $semester == '8' ? 'selected' : '' ?>>Semester 8</option>
                        </select>
                     </div>

                     <button type="submit" class="btn btn-primary w-100">Update Student</button>
                  </form>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
</div>
