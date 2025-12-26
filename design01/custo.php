<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include the configuration file
include 'config.php';

// Start the session
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to the login page if not logged in
    header('Location: login.php');
    exit();
}

// Get the user ID from the session
$user_id = $_SESSION['user_id'];

// Check if user_id is set and valid
if (isset($user_id) && !empty($user_id)) {
    // Fetch user's information from the database
    $select = mysqli_query($conn, "SELECT name, email FROM `user_info` WHERE id = '$user_id'") or die('User information query failed');
    // Fetch user's orders from the database
    // Fetch user's orders from the database
$orders_query = mysqli_query($conn, "SELECT name, method, total_products FROM `cache` WHERE id = '$user_id'") or die(mysqli_error($conn));

} else {
    echo "User ID is not set or invalid.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>User Profile</title>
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
                  <li class="nav-item"><a class="nav-link" href="products.php">Products</a></li>
               </ul>
            </div>
         </nav>
      </div>
   </header>
 <div class="container mt-5">
      <div class="row justify-content-center">
         <div class="col-md-8">
            <div class="profile">
               <?php if(mysqli_num_rows($select) > 0): ?>
               <?php $fetch = mysqli_fetch_assoc($select); ?>
               <h3><?php echo isset($fetch['email']) ? $fetch['email'] : 'No email found'; ?></h3>
               <?php endif; ?>
               <div class="d-flex justify-content-center">
                  <a href="updat.php" class="btn btn-primary me-3">Update Profile</a>
                  <form action="login.php" method="GET">
                     <button type="submit" name="logout" value="<?php echo $user_id; ?>" class="btn btn-danger me-3">Logout</button>
                     <a href="products.php" class="btn btn-secondary">Continue Shopping</a>
                  </form>
               </div>
            </div>
            <?php if(mysqli_num_rows($orders_query) > 0): ?>
            <div class="mt-5">
               <h4>User Orders:</h4>
               <div class="table-responsive">
                  <table class="table table-striped table-hover">
                     <thead class="table-dark">
                        <tr>
                           <th scope="col">Name</th>
                           <th scope="col">Products Ordered</th>
                           <th scope="col">Payment Method</th>
                        </tr>
                     </thead>
                     <tbody>
                        <?php while($order = mysqli_fetch_assoc($orders_query)): ?>
                        <tr>
                           <td><?php echo $order['name']; ?></td>
                           <td><?php echo $order['total_products']; ?></td>
                           <td><?php echo $order['method']; ?></td>
                        </tr>
                        <?php endwhile; ?>
                     </tbody>
                  </table>
               </div>
            </div>
            <?php endif; ?>
         </div>
      </div>
   </div>
 </body>
</html>
