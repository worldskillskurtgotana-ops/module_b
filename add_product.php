<?php
include "auth.php";
include "db.php";

if(isset($_POST['submit'])){
    $company = $_POST['company'];
    $gtin = $_POST['gtin'];
    $name = $_POST['name'];
    $desc = $_POST['desc'];

    $sql = "INSERT INTO product(company_id,gtin_no,product_name,product_desc)
            VALUES('$company','$gtin','$name','$desc')";

    $conn->query($sql);

    header("Location: products.php");
}

$companies = $conn->query("SELECT * FROM company");
?>

<h2>Add Product</h2>

<form method="POST">

<select name="company">
<?php while($c=$companies->fetch_assoc()) { ?>
<option value="<?php echo $c['company_id']; ?>">
<?php echo $c['company_name']; ?>
</option>
<?php } ?>
</select>

<br><br>

<input type="text" name="gtin" placeholder="GTIN"><br><br>
<input type="text" name="name" placeholder="Product Name"><br><br>

<textarea name="desc" placeholder="Description"></textarea>

<br><br>

<button name="submit">Add Product</button>

</form>