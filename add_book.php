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
    $title = trim($_POST['title']);
    $author_id = $_POST['author_id'] ?? '';
    $category_id = $_POST['category_id'] ?? '';
    $publication_year = $_POST['publication_year'] ?? '';
    $isbn  = $_POST['isbn'] ?? '';
    $quantity_in_stock  = $_POST['quantity_in_stock'] ?? '';

    // Validation
    if (empty($name)) $errors['name'] = "Name is required";
    if (empty($title)) $errors['title'] = "Title is required";
    if (empty($author_id)) $errors['author_id'] = "Auther is required";
    if (empty($category_id)) $errors['category_id'] = "Category is required";
    if (empty($publication_year)) $errors['publication_year'] = "Year is required";
    if (empty($isbn)) $errors['isbn'] = "ISBN no. is required";
    if (empty($quantity_in_stock)) $errors['quantity_in_stock'] = "QTY no. is required";

    if (empty($errors)) {
        $name = mysqli_real_escape_string($conn, $name);
        $title = mysqli_real_escape_string($conn, $title);
        $author_id = mysqli_real_escape_string($conn, $author_id);
        $category_id = mysqli_real_escape_string($conn, $category_id);
        $publication_year = mysqli_real_escape_string($conn, $publication_year);
        $quantity_in_stock = mysqli_real_escape_string($conn, $quantity_in_stock);
        $isbn = mysqli_real_escape_string($conn, $isbn);

        $sql = "INSERT INTO books (name, title, author_id, category_id, publication_year, isbn, quantity_in_stock) 
                VALUES ('$name', '$title', '$author_id', '$category_id', '$publication_year', '$isbn','$quantity_in_stock')";

        if (mysqli_query($conn, $sql)) {
            $_SESSION['msg'] = 'added';
            header("Location: book_list.php");
            exit();
        } else {
            $errors['general'] = "Database error: " . mysqli_error($conn);
            echo $errors['general'];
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
                  <h5 class="mb-0 text-white"> Add New Book</h5>
               </div>
               <div class="card-body">
                  <?php if (!empty($errors['general'])): ?>
                     <div class="alert alert-danger"><?php echo $errors['general']; ?></div>
                  <?php endif; ?>

                  <form method="POST" action="">
                     <div class="form-group mb-3">
                        <label for="name">Book Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="">
                        <?php if (!empty($errors['name'])): ?>
                           <small class="text-danger"><?= $errors['name']; ?></small>
                        <?php endif; ?>
                     </div>

                     <div class="form-group mb-3">
                        <label for="email">Title</label>
                        <input type="text" class="form-control" id="title" name="title" value="">
                        <?php if (!empty($errors['title'])): ?>
                           <small class="text-danger"><?= $errors['title']; ?></small>
                        <?php endif; ?>
                     </div>

                     <div class="form-group mb-4">
                        <label for="author_id">Auther</label>
                        <select class="form-control" id="author_id" name="author_id">
                           <option value="">-- Select Auther--</option>
                            <?php
                             $query = 'SELECT * from authers';
                             $data = mysqli_query($conn, $query);
                             $books = mysqli_fetch_all($data, MYSQLI_ASSOC);
                             if(!empty($books)){
                             foreach($books as $row){
                            ?>
                            <option value="<?php echo $row['id'] ?>"><?php echo $row['name']  ?></option>

                            <?php
                             }
                            }
                            ?>
                        </select>
                        <?php if (!empty($errors['author_id'])): ?>
                           <small class="text-danger"><?= $errors['author_id']; ?></small>
                        <?php endif; ?>
                     </div>

                     <div class="form-group mb-4">
                        <label for="category_id">Category</label>
                        <select class="form-control" id="category_id" name="category_id">
                           <option value="">-- Select Category--</option>
                            <?php
                             $query = "SELECT * from categories";
                             $data = mysqli_query($conn, $query);
                             $category = mysqli_fetch_all($data, MYSQLI_ASSOC);
                             if(!empty($category)){
                             foreach($category as $row){
                            ?>
                            <option value="<?php echo $row['id'] ?>"><?php echo $row['name']  ?></option>

                            <?php
                             }
                            }
                            ?>
                        </select>
                        <?php if (!empty($errors['category_id'])): ?>
                           <small class="text-danger"><?= $errors['category_id']; ?></small>
                        <?php endif; ?>
                     </div>

                     <div class="form-group mb-4">
                         <label for="publication_year">Publish year</label>
                         <input type="text" id="publication_year" name="publication_year" value="" class="form-control"/>
                    </div>

                     <div class="form-group mb-4">
                         <label for="isbn">ISBN No.</label>
                         <input type="text" id="isbn" name="isbn" value="" class="form-control"/>
                    </div>
                     <div class="form-group mb-4">
                         <label for="quantity_in_stock">Quantity</label>
                         <input type="text" id="quantity_in_stock" name="quantity_in_stock" value="" class="form-control"/>
                    </div>

                     <button type="submit" class="btn btn-primary w-100">Add Book</button>
                  </form>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
</div>