<?php

include 'config.php';

$message = array(); 

if(isset($_POST['submit'])){
    $name = mysqli_real_escape_string($conn, $_POST['contactName']);
    $email = mysqli_real_escape_string($conn, $_POST['contactEmail']);
    $mess = mysqli_real_escape_string($conn, $_POST['contactMessage']);
    $insert = mysqli_query($conn, "INSERT INTO contact (name, email, mess) VALUES ('$name', '$email', '$mess')") or die('query failed'); 
    $message[] = 'Message Sent successfully';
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

    <title>Main</title>
<style>
        /* Custom styles for the search bar */
        .search-container {
            display: flex;
            align-items: center;
            max-width: 800px;
            margin: 0 auto;
        }
        .search-input {
            width: 100%;
            padding: 10px;
            border-radius: 5px 0 0 5px;
            border: 2px solid #28a745; /* Green border color */
            font-size: 16px;
            background-image: url('vegetable_icon.png'); /* Vegetable icon */
            background-repeat: no-repeat;
            background-position: 10px center;
            padding-left: 40px; /* Adjust padding for icon */
        }
        .search-button {
            padding: 10px 15px;
            background-color: #f8f9fa;
            border: 2px solid #28a745; /* Green border color */
            border-left: none;
            border-radius: 0 5px 5px 0;
            cursor: pointer;
        }
        .search-button i {
            color: #28a745; /* Green color for icon */
        }
    </style>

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
                        <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li
                        <li class="nav-item"><a class="nav-link" href="register.php">Sign up</a></li>
                        <li class="nav-item"><a class="nav-link" href="login.php">Sign in</a></li>
                    </ul>
                </div>
            </nav>
        </div>
    </header>
    <!--- Banner -->
    <section class="container-fluid">
        <div class="row">
            <div class="col-md-6 d-flex align-items-center justify-content-center bg-warning text-white p-5">
                <div>
                    <h1>Discover fresh products with Eco-Farm</h1>
                    <p class="mb-4"><em>A platform for all kinds of customers.<br>Fresh Products served right.</em></p>
                    <a href="product.php" class="btn btn-light btn-lg">Shop Now &#10142;</a>
                </div>
            </div>
            <div class="col-md-6 banner-image"></div>
        </div>
    </section>
    
    <!--- Featured Products -->
    <div class="container my-5">
        <h2 class="text-center mb-4">Featured Products</h2>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
            <div class="col">
                <div class="card h-100">
                    <img src="veg.jpg" class="card-img-top" alt="Product">
                    <div class="card-body">
                        <h5 class="card-title"> Vegetables</h5>
                        <p class="card-text">299.00TK</p>
                        <form action="product.php" method="GET">
                            <input type="submit" class="btn btn-warning" value="Add to Cart">
                        </form>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100">
                    <img src="egg.jpg" class="card-img-top" alt="Product">
                    <div class="card-body">
                        <h5 class="card-title">Fresh Eggs</h5>
                        <p class="card-text">149.00TK</p>
                      <form action="product.php" method="GET">

                     <input type="submit" class="btn btn-warning" value="Add to Cart">
                        </form>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100">
                    <img src="hibi.jpg" class="card-img-top" alt="Product">
                    <div class="card-body">
                        <h5 class="card-title">Hibicus Tea</h5>
                        <p class="card-text">45.00TK</p>
                        <form action="product.php" method="GET">
                            <input type="submit" class="btn btn-warning" value="Add to Cart">
                        </form>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100">
                    <img src="aloe.jpg" class="card-img-top" alt="Aloe Vera">
                    <div class="card-body">
                        <h5 class="card-title">Aloe Vera</h5>
                        <p class="card-text">199.00TK</p>
                        <form action="product.php" method="GET">
                            <input type="submit" class="btn btn-warning" value="Add to Cart">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <hr>

    <!--- New Product -->
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6">
                <img src="morin.jpg" class="img-fluid" alt="New Product">
            </div>
            <div class="col-md-6 d-flex align-items-center">
                <div>
                    <p>Our Newest Product Offer</p>
                    <h1>Moringa</h1>
                    <small>Moringa is an important food source in some parts of the world. It can be grown cheaply and easily, and retains much of its nutritional value when dried.</small>
                    <br>
                    <form action="product.php" method="GET">
                        <input type="submit" class="btn btn-warning" value="Add to Cart">
                    </form>
                </div>
            </div>
        </div>
    </div>
    <hr>
<!-- Contact Us Section -->
<section id="contact" class="container my-5">
    <div class="row">
        <div class="col-12 mb-4">
            <h2 class="text-center">Contact Us</h2>
        </div>
        <div class="col-md-8 mx-auto border rounded p-4 shadow-sm">
            <form action="" method="post" enctype="multipart/form-data" class="p-5">
                <div class="mb-3">
                    <?php 
                    if(isset($message)){
                        foreach($message as $msg){
                            echo '<div class="message">' . $msg . '</div>';
                        }
                    }
                    ?>   
                    <label for="contactName" class="form-label">Name</label>
                    <input type="text" class="form-control" id="contactName" name="contactName" placeholder="Enter your name">
                </div>
                <div class="mb-3">
                    <label for="contactEmail" class="form-label">Email</label>
                    <input type="email" class="form-control" id="contactEmail" name="contactEmail" placeholder="Enter your email">
                </div>
                <div class="mb-3">
                    <label for="contactMessage" class="form-label">Message</label>
                    <textarea class="form-control" id="contactMessage" name="contactMessage" rows="3" placeholder="Your message"></textarea>
                </div>
                <button type="submit" name="submit" class="btn btn-warning">Submit</button>
            </form>
        </div>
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