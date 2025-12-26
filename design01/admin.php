<?php

@include 'config.php';

$message = []; // Initialize $message array

if (isset($_POST['add_product'])) {
    $p_name = $_POST['p_name'];
    $p_price = $_POST['p_price'];
    $p_image = $_FILES['p_image']['name'];
    $p_image_tmp_name = $_FILES['p_image']['tmp_name'];
    $p_image_folder = 'uploaded_img/' . $p_image;

    $insert_query = mysqli_prepare($conn, "INSERT INTO `products` (name, price, image) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($insert_query, 'sss', $p_name, $p_price, $p_image);
    $insert_success = mysqli_stmt_execute($insert_query);

    if ($insert_success) {
        move_uploaded_file($p_image_tmp_name, $p_image_folder);
        $message[] = 'Product added successfully';
    } else {
        $message[] = 'Could not add the product';
    }
}

if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    $delete_query = mysqli_query($conn, "DELETE FROM `products` WHERE id = $delete_id ");
    if ($delete_query) {
        header('location:admin.php');
        $message[] = 'Product has been deleted';
    } else {
        header('location:admin.php');
        $message[] = 'Product could not be deleted';
    }
}

if (isset($_POST['update_product'])) {
    $update_p_id = $_POST['update_p_id'];
    $update_p_name = $_POST['update_p_name'];
    $update_p_price = $_POST['update_p_price'];
    $update_p_image = $_FILES['update_p_image']['name'];
    $update_p_image_tmp_name = $_FILES['update_p_image']['tmp_name'];
    $update_p_image_folder = 'uploaded_img/' . $update_p_image;

    $update_query = mysqli_prepare($conn, "UPDATE `products` SET name = ?, price = ?, image = ? WHERE id = ?");
    mysqli_stmt_bind_param($update_query, 'sssi', $update_p_name, $update_p_price, $update_p_image, $update_p_id);
    $update_success = mysqli_stmt_execute($update_query);

    if ($update_success) {
        move_uploaded_file($update_p_image_tmp_name, $update_p_image_folder);
        $message[] = 'Product updated successfully';
        header('location:admin.php');
    } else {
        $message[] = 'Product could not be updated';
    }
}

if(isset($_GET['logout'])){
    // Start the session if it's not already started
    session_start();
    // Unset all session variables
    $_SESSION = array();
    // Destroy the session
    session_destroy();
    // Redirect to the login page
    header('location: login.php');
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="style1.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css" rel="stylesheet">
    <title>Farmer Panel</title>
</head>
<body>
<center>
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
                        <li class="nav-item"><a class="nav-link"  href="?logout">Log out</a></li>
                    </ul>
                </div>
            </nav>
        </div>
    </header>
<?php
if (isset($message)) {
    foreach ($message as $msg) {
        echo '<div class="message"><span>' . $msg . '</span> <i class="fas fa-times" onclick="this.parentElement.style.display = `none`;"></i> </div>';
    }
}
?>
<div class="container">
    <section>
        <form action="" method="post" class="add-product-form" enctype="multipart/form-data">
            <h3>Add a new product</h3>
            <input type="text" name="p_name" placeholder="Enter the product name" class="box" required>
            <input type="number" name="p_price" min="0" placeholder="Enter the product price" class="box" required>
            <input type="file" name="p_image" accept="image/png, image/jpg, image/jpeg" class="box" required>
            <input type="submit" value="Add the product" name="add_product" class="btn">
        </form>
    </section>
    <section class="display-product-table">
        <table>
            <thead>
            <th>Product image</th>
            <th>Product name</th>
            <th>Product price</th>
            <th>Action</th>
            </thead>
            <tbody>
            <?php
            $select_products = mysqli_query($conn, "SELECT * FROM `products`");
            if (mysqli_num_rows($select_products) > 0) {
                while ($row = mysqli_fetch_assoc($select_products)) {
                    ?>
                    <tr>
                        <td><img src="uploaded_img/<?php echo $row['image']; ?>" height="100" alt=""></td>
                        <td><?php echo $row['name']; ?></td>
                        <td>$<?php echo $row['price']; ?>/-</td>
                        <td>
                            <a href="admin.php?delete=<?php echo $row['id']; ?>"
                               class="delete-btn" onclick="return confirm('Are you sure you want to delete this?');">
                                <i class="fas fa-trash"></i> Delete
                            </a>
                            <a href="admin.php?edit=<?php echo $row['id']; ?>" class="option-btn">
                                <i class="fas fa-edit"></i> Update
                            </a>
                        </td>
                    </tr>
                    <?php
                }
            } else {
                echo "<tr><td colspan='4' class='empty'>No product added</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </section>
    <section class="edit-form-container">
        <?php
        if (isset($_GET['edit'])) {
            $edit_id = $_GET['edit'];
            $edit_query = mysqli_query($conn, "SELECT * FROM `products` WHERE id = $edit_id");
            if (mysqli_num_rows($edit_query) > 0) {
                while ($fetch_edit = mysqli_fetch_assoc($edit_query)) {
                    ?>
                    <form action="" method="post" enctype="multipart/form-data">
                        <img src="uploaded_img/<?php echo $fetch_edit['image']; ?>" height="200" alt="">
                        <input type="hidden" name="update_p_id" value="<?php echo $fetch_edit['id']; ?>">
                        <input type="text" class="box" required name="update_p_name"
                               value="<?php echo $fetch_edit['name']; ?>">
                        <input type="number" min="0" class="box" required name="update_p_price"
                               value="<?php echo $fetch_edit['price']; ?>">
                        <input type="file" class="box" required name="update_p_image"
                               accept="image/png, image/jpg, image/jpeg">
                        <input type="submit" value="Update the product" name="update_product" class="btn">
                        <input type="reset" value="Cancel" id="close-edit" class="option-btn">
                    </form>
                    <?php
                }
            }
        }
        ?>
    </section>
</div>
</body>
</html>
