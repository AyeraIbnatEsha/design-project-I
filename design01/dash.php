<?php
include 'config.php';
session_start();
$user_id = $_SESSION["user_id"];
if (!isset($user_id)) {
    header('location:login.php');
    exit(); 
}
if(isset($_GET['logout'])){
    unset($user_id); 
    session_destroy(); 
    header('location:login.php'); 
    exit(); 
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css" rel="stylesheet">

    <title>User Type</title>
</head>

<body>
    <header class="bg-light">
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-light">
                <a class="navbar-brand" href="/">
                    <img src="pic01.jpg" alt="Logo" width="35" height="35">
                </a>
                <div>
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="register.php">Sign up</a></li>                        
                        <li class="nav-item"><a class="nav-link" href="?logout">Logout</a></li>
                    </ul>
                </div>
            </nav>
        </div>
    </header>
 <section>
    <div class="d-flex flex-column align-items-center bg-light">
            <?php
            $select = mysqli_query($conn, "SELECT * FROM user_info WHERE id='$user_id'") or die('query failed'); 
            if (mysqli_num_rows($select) > 0) {
                $fetch = mysqli_fetch_assoc($select);
            }
            ?>
            <h3 class="text-center mb-4"><?php echo $fetch['name'] ?? ''; ?></h3>
              <a href="custo.php" class="btn btn-light btn-lg">Customer</a>
               <a href="farmda.php" class="btn btn-light btn-lg">Farmer</a>
 </div>
</section>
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
                        <li><a href="index.php" class="text-decoration-none text-light">Home</a></li>
                        <li><a href="products.php" class="text-decoration-none text-light">Products</a></li>
                        <li><a href="cart.html" class="text-decoration-none text-light">Cart</a></li>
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
