<?php
session_start();
require_once 'dv.php';

if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit();
}

$errors = [];
$name = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    
    // Validation
    if (empty($name)) $errors['name'] = "Name is required";
    
    if (empty($errors)) {
        $name = mysqli_real_escape_string($conn, $name);
       

        $sql = "INSERT INTO categories (name) 
                VALUES ('$name')";

        if (mysqli_query($conn, $sql)) {
            $_SESSION['toast'] = "Auther registered successfully!";
            header("Location: category_list.php");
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
                  <h5 class="mb-0 text-white"> Add New category</h5>
               </div>
               <div class="card-body">
                  <?php if (!empty($errors['general'])): ?>
                     <div class="alert alert-danger"><?php echo $errors['general']; ?></div>
                  <?php endif; ?>

                  <form method="POST" action="">
                     <div class="form-group mb-3">
                        <label for="name">category Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($name) ?>">
                        <?php if (!empty($errors['name'])): ?>
                           <small class="text-danger"><?= $errors['name']; ?></small>
                        <?php endif; ?>
                     </div>
  

                     <button type="submit" class="btn btn-primary w-100">Register category</button>
                  </form>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
</div>