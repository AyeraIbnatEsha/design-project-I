<?php

include 'config.php';

if(isset($_POST['submit'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = mysqli_real_escape_string($conn, md5($_POST['password']));
    $cpass = mysqli_real_escape_string($conn, md5($_POST['cpassword']));

    $select = mysqli_query($conn, "SELECT * FROM user_info WHERE email='$email' AND password='$pass'") or die ('query failed');

    if(mysqli_num_rows($select) > 0){
        $message[] = 'User already exists';
    } else {
        if($pass != $cpass) {
            $message[] = 'Confirm password does not match';
        } else {
            $insert = mysqli_query($conn, "INSERT INTO user_info (name, email, password) VALUES ('$name', '$email', '$pass')") or die('query failed'); 
            $message[] = 'Account created successfully';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Register</title>
   <!-- Bootstrap CSS -->
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
   <!-- Custom CSS -->
   <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
   <header class="bg-light">
      <div class="container">
         <nav class="navbar navbar-expand-lg navbar-light">
            <a class="navbar-brand" href="/">
               <img src="pic01.jpg" alt="Logo" width="35" height="35">
            </a>
            <div class="collapse navbar-collapse">
               <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                  <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                  <li class="nav-item"><a class="nav-link" href="product.php">Products</a></li>
                  <li class="nav-item"><a class="nav-link" href="login.php">Sign in</a></li>
               </ul>
            </div>
         </nav>
      </div>
   </header>
   <section class="container-fluid">
      <div class="d-flex flex-column align-items-center bg-light">
         <form action="" method="post" enctype="multipart/form-data" class="p-5">
            <h2>Create Account</h2>
            <?php 
               if(isset($message)){
                  foreach($message as $msg){
                     echo '<div class="alert alert-danger">' . $msg . '</div>';
                  }
               }
            ?>
            <div class="mb-3">
               <input type="text" name="name" placeholder="Enter username" class="form-control" required>
            </div>
            <div class="mb-3">
               <input type="email" name="email" placeholder="Enter email" class="form-control" required>
            </div>
            <div class="mb-3">
               <input type="password" name="password" placeholder="Enter password" class="form-control" required>
            </div>
            <div class="mb-3">
               <input type="password" name="cpassword" placeholder="Confirm password" class="form-control" required>
            </div>
            <div class="mb-3">
               <input type="submit" name="submit" value="Complete registration" class="btn btn-warning custom-btn">
            </div>
         </form>
         <p>Already have an account? <a href="login.php">Sign in</a></p>
      </div>
   </section>
<!--- Footer -->
    <footer class="bg-dark text-light py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <img src="pic01.jpg" alt="Logo" class="mb-2" width="100">
                    <p>Fresh Produce !<br>Served hot !</p>
                </div>
                <div class="col-md-3">
                    <h3>Navigation</h3>
                    <ul class="list-unstyled">
                        <li><a href="/" class="text-decoration-none text-light">Home</a></li>
                        <li><a href="product.php" class="text-decoration-none text-light">Products</a></li>
                        <li><a href="#contact" class="text-decoration-none text-light">Contact</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h3>Useful Links</h3>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-decoration-none text-light">Coupons</a></li>
                        <li><a href="#" class="text-decoration-none text-light">Blog Post</a></li>
                        <li><a href="#" class="text-decoration-none text-light">Return Policy</a></li>
                        <li><a href="#" class="text-decoration-none text-light">Join Affiliate</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h3>Follow Us</h3>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-decoration-none text-light">Facebook</a></li>
                        <li><a href="#" class="text-decoration-none text-light">Twitter</a></li>
                        <li><a href="#" class="text-decoration-none text-light">Instagram</a></li>
                        <li><a href="#" class="text-decoration-none text-light">YouTube</a></li>
                    </ul>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center">&copy; Copyright 2023 - Eco-Farming System</div>
        </div>
    </footer>
</body>
</html>
