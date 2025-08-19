<?php
session_start();
require_once("dv.php");
if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit();
}
?>
<?php include("sidebar.php"); ?>
<?php include("header.php"); ?>

<div id="content">
<div class="midde_cont">

                  <div class="container-fluid">
                     <div class="row column_title">
                        <div class="col-md-12">
                           <div class="page_title">
                              <h2>Dashboard</h2>
                           </div>
                        </div>
                     </div>
                     <div class="row column1">
                        <div class="col-md-6 col-lg-3">
                           <div class="full counter_section margin_bottom_30">
                              <div class="couter_icon">
                                 <div> 
                                    <i class="fa fa-user yellow_color"></i>
                                 </div>
                              </div>
                              <div class="counter_no">
                                 <div>
                                    <?php
                                     $query = "SELECT COUNT(*) as total FROM students";
                                     $result = mysqli_query($conn, $query);
                                     $row = mysqli_fetch_assoc($result);
                                     $total_students = $row['total'];
                                    ?>
                                    <p class="total_no"><?php echo $total_students ?></p>
                                    <p class="head_couter">Students</p>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                           <div class="full counter_section margin_bottom_30">
                              <div class="couter_icon">
                                 <div> 
                                    <i class="fa fa-user blue1_color"></i>
                                 </div>
                              </div>
                              <div class="counter_no">
                                 <div>
                                    <?php
                                     $query = "SELECT COUNT(*) as total FROM authers";
                                     $result = mysqli_query($conn, $query);
                                     $row = mysqli_fetch_assoc($result);
                                     $total_autherss = $row['total'];
                                    ?>
                                    <p class="total_no"><?php echo $total_autherss ?></p>
                                    <p class="head_couter">Authers</p>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                           <div class="full counter_section margin_bottom_30">
                              <div class="couter_icon">
                                 <div> 
                                    <i class="fa fa-cloud-download green_color"></i>
                                 </div>
                              </div>
                              <div class="counter_no">
                                 <div>
                                    <?php
                                     $query = "SELECT COUNT(*) as total FROM categories";
                                     $result = mysqli_query($conn, $query);
                                     $row = mysqli_fetch_assoc($result);
                                     $total_category = $row['total'];
                                    ?>
                                    <p class="total_no"><?php echo $total_category ?></p>
                                    <p class="head_couter">Categories</p>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                           <div class="full counter_section margin_bottom_30">
                              <div class="couter_icon">
                                 <div> 
                                    <i class="fa fa-book yellow_color"></i>
                                 </div>
                              </div>
                              <div class="counter_no">
                                 <div>
                                    <?php
                                     $query = "SELECT COUNT(*) as total FROM books";
                                     $result = mysqli_query($conn, $query);
                                     $row = mysqli_fetch_assoc($result);
                                     $total_book = $row['total'];
                                    ?>
                                    <p class="total_no"><?php echo $total_book;  ?></p>
                                    <p class="head_couter">Books</p>
                                 </div>
                              </div>
                           </div>
                        </div>
                        </div>
                        <div class="row column1">
                            
                        <div class="col-md-6 col-lg-3">
                           <div class="full counter_section margin_bottom_30">
                              <div class="couter_icon">
                                 <div> 
                                    <i class="fa fa-book red_color"></i>
                                 </div>
                              </div>
                              <div class="counter_no">
                                 <div>
                                     <?php
                                     $query = "SELECT COUNT(*) as total FROM book_issues where issue_status='N'";
                                     $result = mysqli_query($conn, $query);
                                     $row = mysqli_fetch_assoc($result);
                                     $book_issues = $row['total'];
                                    ?>
                                    <p class="total_no"><?php echo $book_issues;  ?></p>
                                    <p class="head_couter">Issued Books</p>
                                 </div>
                              </div>
                           </div>
                        </div>

                        <div class="col-md-6 col-lg-3">
                           <div class="full counter_section margin_bottom_30">
                              <div class="couter_icon">
                                 <div> 
                                    <i class="fa fa-book green_color"></i>
                                 </div>
                              </div>
                              <div class="counter_no">
                                 <div>
                                     <?php
                                     $query = "SELECT COUNT(*) as total FROM book_issues where issue_status='Y'";
                                     $result = mysqli_query($conn, $query);
                                     $row = mysqli_fetch_assoc($result);
                                     $book_return = $row['total'];
                                    ?>
                                    <p class="total_no"><?php echo $book_return;  ?></p>
                                    <p class="head_couter">Returned Books</p>
                                 </div>
                              </div>
                           </div>
                        </div>
                        </div>
                     </div>
                  </div>
</div>
</div>

