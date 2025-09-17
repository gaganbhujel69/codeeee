<?php

@include 'config.php';
require __DIR__ . '/vendor/autoload.php'; // AWS SDK

use Aws\S3\S3Client;
use Aws\Exception\AwsException;

// S3 configuration
$s3_bucket = 'ums-static-assets-yourname'; // replace with your bucket name
$s3_region = 'us-east-1';                  // replace with your region

// Create S3 client
$s3 = new S3Client([
    'version' => 'latest',
    'region'  => $s3_region,
]);

if(isset($_POST['add_product'])){

   $product_name = $_POST['product_name'];
   $product_price = $_POST['product_price'];
   $product_image = $_FILES['product_image']['name'];
   $product_image_tmp_name = $_FILES['product_image']['tmp_name'];

   if(empty($product_name) || empty($product_price) || empty($product_image)){
      $message[] = 'Please fill out all fields';
   } else {
      // Upload image to S3
      $s3_key = 'uploaded_img/' . basename($product_image);

      try {
          $result = $s3->putObject([
              'Bucket' => $s3_bucket,
              'Key'    => $s3_key,
              'SourceFile' => $product_image_tmp_name,
              'ACL'    => 'public-read',
          ]);

          // Get the public S3 URL
          $s3_url = $result['ObjectURL'];

          // Insert product into DB
          $insert = "INSERT INTO products(name, price, image) VALUES('$product_name', '$product_price', '$s3_url')";
          $upload = mysqli_query($conn, $insert);

          if($upload){
              $message[] = 'New product added successfully!';
          } else {
              $message[] = 'Could not add the product to DB';
          }

      } catch (AwsException $e) {
          $message[] = 'S3 Upload Error: ' . $e->getMessage();
      }
   }

}

if(isset($_GET['delete'])){
   $id = $_GET['delete'];
   mysqli_query($conn, "DELETE FROM products WHERE id = $id");
   header('location:admin_page.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Admin Page</title>

   <!-- Font Awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

   <!-- S3-hosted CSS -->
   <link rel="stylesheet" href="https://ums-static-assets-yourname.s3.us-east-1.amazonaws.com/css/style.css">

</head>
<body>

<?php
if(isset($message)){
   foreach($message as $msg){
      echo '<span class="message">'.$msg.'</span>';
   }
}
?>
   
<div class="container">

   <div class="admin-product-form-container">

      <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" enctype="multipart/form-data">
         <h3>Add a New Product</h3>
         <input type="text" placeholder="Enter product name" name="product_name" class="box">
         <input type="number" placeholder="Enter product price" name="product_price" class="box">
         <input type="file" accept="image/png, image/jpeg, image/jpg" name="product_image" class="box">
         <input type="submit" class="btn" name="add_product" value="Add Product">
      </form>

   </div>

   <?php
   $select = mysqli_query($conn, "SELECT * FROM products");
   ?>
   <div class="product-display">
      <table class="product-display-table">
         <thead>
         <tr>
            <th>ID</th>
            <th>Product Image</th>
            <th>Product Name</th>
            <th>Product Price</th>
            <th>Action</th>
         </tr>
         </thead>
         <?php while($row = mysqli_fetch_assoc($select)){ ?>
         <tr>
            <td><?php echo $row['id']; ?></td>
            <td><img src="<?php echo $row['image']; ?>" height="100" alt=""></td>
            <td><?php echo $row['name']; ?></td>
            <td>$<?php echo $row['price']; ?>/-</td>
            <td>
               <a href="admin_update.php?edit=<?php echo $row['id']; ?>" class="btn"> <i class="fas fa-edit"></i> Edit </a>
               <a href="index.php?delete=<?php echo $row['id']; ?>" class="btn"> <i class="fas fa-trash"></i> Delete </a>
            </td>
         </tr>
         <?php } ?>
      </table>
   </div>

</div>

</body>
</html>
