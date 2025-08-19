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
   
<?php if (isset($_SESSION['msg']) && $_SESSION['msg'] === 'updated') : ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        Book updated successfully!
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php unset($_SESSION['msg']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['msg']) && $_SESSION['msg'] === 'deleted') : ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        Book deleted successfully!
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php unset($_SESSION['msg']); ?>
<?php endif; ?>





     <a href="add_book.php" class="btn btn-primary mb-2"> + Add New Book</a>


     
   <div style="padding:10px;background:#214162;"><h2 class="text-white">Book List</h2></div>
   <div class="container-fluid">
   
      <div class="row justify-content-center">
       
                 <table class="table table-bordered">
                    <thead>
                        <tr>
                        <th scope="col">#</th>
                        <th scope="col">Name</th>
                        <th scope="col">Title</th>
                        <th scope="col">Auther</th>
                        <th scope="col">Category</th>
                        <th scope="col">Year</th>
                        <th scope="col">ISBN No.</th>
                        <th scope="col">Stock</th>
                        <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                           $i = 1;
                           $query = 'SELECT * FROM books';
                           $results = mysqli_query($conn, $query);
                           $students = mysqli_fetch_all($results, MYSQLI_ASSOC);
                           if(!empty($students)){
                             foreach($students as $row){
                           
                          
                        ?>
                        <tr>
                            <td><?php echo $i++ ?></td>
                            <td><?php echo $row['name'] ?></td>
                            <td><?php echo $row['title'] ?></td>
                            <td><?php echo $row['author_id'] ?></td>
                            <td><?php echo $row['category_id'] ?></td>
                            <td><?php echo $row['publication_year'] ?></td>
                            <td><?php echo $row['isbn'] ?></td>
                            <td><?php echo $row['quantity_in_stock'] ?></td>
                            <td>
                                <a href=".php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="delete_book.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this student?');">Delete</a>
                            </td>
                        </tr>
                        <?php
                             }
                        } ?>

                    </tbody>
                    </table>
              
          
         </div>
      
   </div>
</div>
</div>