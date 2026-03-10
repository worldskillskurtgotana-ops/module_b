<?php
include "auth.php";
include "db.php";

$id = $_GET['id'];

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $desc = $_POST['desc'];

    $sql = "UPDATE product 
            SET product_name='$name',
                product_desc='$desc'
            WHERE product_id='$id'";

    $conn->query($sql);

    header("Location: products.php");
}

$product = $conn->query("SELECT * FROM product WHERE product_id='$id'");
$row = $product->fetch_assoc();
?>

<h2>Edit Product</h2>

<form method="POST">

<input type="text" name="name" value="<?php echo $row['product_name']; ?>"><br><br>

<textarea name="desc"><?php echo $row['product_desc']; ?></textarea>

<br><br>

<button name="update">Update</button>

</form>