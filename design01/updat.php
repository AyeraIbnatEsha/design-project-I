<?php

include 'config.php';
session_start();
$user_id = $_SESSION['user_id'];

// Fetch user's information from the database
$select = mysqli_query($conn, "SELECT * FROM `user_info` WHERE id = '$user_id'") or die('query failed');
if(mysqli_num_rows($select) > 0){
    $fetch = mysqli_fetch_assoc($select);
}

$message = []; // Define an empty array for messages

if(isset($_POST['update_profile'])){
    $update_name = mysqli_real_escape_string($conn, $_POST['update_name']);
    $update_email = mysqli_real_escape_string($conn, $_POST['update_email']);

    mysqli_query($conn, "UPDATE `user_info` SET name = '$update_name', email = '$update_email' WHERE id = '$user_id'") or die('query failed');

    $old_pass = $_POST['old_pass'];
    $update_pass = mysqli_real_escape_string($conn, md5($_POST['update_pass']));
    $new_pass = mysqli_real_escape_string($conn, md5($_POST['new_pass']));
    $confirm_pass = mysqli_real_escape_string($conn, md5($_POST['confirm_pass']));

    if(!empty($update_pass) || !empty($new_pass) || !empty($confirm_pass)){
        if($update_pass != $old_pass){
            $message[] = 'old password not matched!';
        }elseif($new_pass != $confirm_pass){
            $message[] = 'confirm password not matched!';
        }else{
            mysqli_query($conn, "UPDATE `user_info` SET password = '$confirm_pass' WHERE id = '$user_id'") or die('query failed');
            $message[] = 'password updated successfully!';
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Update Profile</title>
   <!-- Bootstrap CSS -->
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
   <!-- Font Awesome -->
   <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css" rel="stylesheet">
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
                  <li class="nav-item"><a class="nav-link" href="products.html">Products</a></li>
               </ul>
            </div>
         </nav>
      </div>
   </header>
   <div class="container mt-5">
      <div class="row justify-content-center">
         <div class="col-md-6">
            <div class="card">
               <div class="card-header bg-primary text-white">Update Profile</div>
               <div class="card-body">
                  <form action="" method="post" enctype="multipart/form-data">
                     <?php
                        if(!empty($message)){
                           foreach($message as $msg){
                              echo '<div class="alert alert-danger">'.$msg.'</div>';
                           }
                        }
                     ?>
                     <div class="mb-3">
                        <label for="update_name" class="form-label">Username:</label>
                        <input type="text" id="update_name" name="update_name" value="<?php echo isset($fetch['name']) ? $fetch['name'] : ''; ?>" class="form-control">
                     </div>
                     <div class="mb-3">
                        <label for="update_email" class="form-label">Your Email:</label>
                        <input type="email" id="update_email" name="update_email" value="<?php echo isset($fetch['email']) ? $fetch['email'] : ''; ?>" class="form-control">
                     </div>
                     <div class="mb-3">
                        <label for="update_pass" class="form-label">Old Password:</label>
                        <input type="password" id="update_pass" name="update_pass" placeholder="Enter previous password" class="form-control">
                     </div>
                     <div class="mb-3">
                        <label for="new_pass" class="form-label">New Password:</label>
                        <input type="password" id="new_pass" name="new_pass" placeholder="Enter new password" class="form-control">
                     </div>
                     <div class="mb-3">
                        <label for="confirm_pass" class="form-label">Confirm Password:</label>
                        <input type="password" id="confirm_pass" name="confirm_pass" placeholder="Confirm new password" class="form-control">
                     </div>
                     <input type="hidden" name="old_pass" value="<?php echo isset($fetch['password']) ? $fetch['password'] : ''; ?>">
                     <button type="submit" class="btn btn-primary" name="update_profile">Update Profile</button>
                     <a href="admin.php" class="btn btn-secondary">Go Back</a>
                  </form>
               </div>
            </div>
         </div>
      </div>
   </div>
  </body>
</html>
