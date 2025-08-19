<?php
require_once 'dv.php';


$errors = [];
$id = $_GET['id'] ?? 0;

// Fetch student data
$query = "SELECT * FROM categories WHERE id = $id";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) === 0) {
    die("category not found.");
}

$data = mysqli_fetch_assoc($result);

// Assign variables for the form
$name = $data['name'];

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
                  <h5 class="mb-0 text-white"> Edit category Information</h5>
               </div>
               <div class="card-body">
                  <form method="POST" action="update_category.php">
                     <input type="hidden" name="id" value="<?= $id ?>">

                     <div class="form-group mb-3">
                        <label for="name">Full Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($name) ?>">
                     </div>

                     

                     
                     
                     
                    

                     <button type="submit" class="btn btn-primary w-100">Update category</button>
                  </form>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
</div>
