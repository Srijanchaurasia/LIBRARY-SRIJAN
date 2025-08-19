<?php
session_start();
require_once 'dv.php';

$message = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
   $userid = $_POST['userid'] ?? '';
   $password = $_POST['password'] ?? '' ;

   $userid = mysqli_real_escape_string($conn, $userid);
   $password = mysqli_real_escape_string($conn, $password);
   $password_md5 = md5($password);

   $sql = "SELECT * FROM user WHERE userid = '$userid'";
   $result = mysqli_query($conn, $sql);

   if($result && mysqli_num_rows($result) === 1) {
      $user = mysqli_fetch_assoc($result);
      if($user['password'] === $password_md5) {
         $_SESSION['userid'] = $userid;
         header("location: index.php");
      }else{
         $_SESSION['error'] = "Invalid password";
      }
   }
   else {
      $_SESSION['error'] = "userid not found .";
    }

   }
?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <!-- basic -->
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <!-- mobile metas -->
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="viewport" content="initial-scale=1, maximum-scale=1">
      <!-- site metas -->
      <title>Library-managment</title>
      <meta name="keywords" content="">
      <meta name="description" content="">
      <meta name="author" content="">
      <!-- site icon -->
      <link rel="icon" href=""C:\xampp\htdocs\lms\images\hewett logo.jpg"" type="image/png" />
      <!-- bootstrap css -->
      <link rel="stylesheet" href="css/bootstrap.min.css" />
      <!-- site css -->
      <link rel="stylesheet" href="style.css" />
      <!-- responsive css -->
      <link rel="stylesheet" href="css/responsive.css" />
      <!-- color css -->
      <link rel="stylesheet" href="css/colors.css" />
      <!-- select bootstrap -->
      <link rel="stylesheet" href="css/bootstrap-select.css" />
      <!-- scrollbar css -->
      <link rel="stylesheet" href="css/perfect-scrollbar.css" />
      <!-- custom css -->
      <link rel="stylesheet" href="css/custom.css" />
      <!-- calendar file css -->
      <link rel="stylesheet" href="js/semantic.min.css" />
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
      <![endif]-->
   </head>
   <body class="inner_page login">
      <div class="full_container">
         <div class="container">
            <div class="center verticle_center full_height">
               <div class="login_section">
                  <div class="logo_login">
                     <div class="center">
                        <img width="210" src="images/logo/hewett_logo.jpg" alt="#" />
                     </div>
                  </div>
                  <div class="login_form">
                     <form method="post">
                        <fieldset>
                           <div class="field">
                              <label class="label_field">User Id </label>
                              <input type="text" name="userid" placeholder="enter your userid" />
                           </div>
                           <div class="field">
                              <label class="label_field">Password</label>
                              <input type="password" name="password" placeholder="Password" />
                           </div>
                           <div class="field">
                              
                           </div>
                           <div class="field margin_0">
                              <label class="label_field hidden">hidden label</label>
                              <input type="submit" value="Sign In"
                              class="main_bt" style="margin-top: 40px;">

                              <?php if (isset($_SESSION['error'])): ?>
                                 <div style="color: red;">
                                    <?php
                                    echo $_SESSION['error'];
                                    unset($_SESSION['error']);
                                    ?>
                                 </div>
                              <?php endif; ?>


                          </div>

                        </fieldset>
                     </form>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- jQuery -->
      <script src="js/jquery.min.js"></script>
      <script src="js/popper.min.js"></script>
      <script src="js/bootstrap.min.js"></script>
      <!-- wow animation -->
      <script src="js/animate.js"></script>
      <!-- select country -->
      <script src="js/bootstrap-select.js"></script>
      <!-- nice scrollbar -->
      <script src="js/perfect-scrollbar.min.js"></script>
      <script>
         var ps = new PerfectScrollbar('#sidebar');
      </script>
      <!-- custom js -->
      <script src="js/custom.js"></script>
   </body>
</html>