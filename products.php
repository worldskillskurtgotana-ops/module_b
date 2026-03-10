<?php
include "auth.php";
include "db.php";

$sql = "SELECT product.*, company.company_name 
        FROM product
        LEFT JOIN company ON product.company_id = company.company_id";

$result = $conn->query($sql);
?>

<h2>Products</h2>

<a href="add_product.php">Add Product</a>
<br><br>

<table border="1">
<tr>
<th>ID</th>
<th>Company</th>
<th>GTIN</th>
<th>Name</th>
<th>Description</th>
<th>Action</th>
</tr>

<?php while($row=$result->fetch_assoc()) { ?>

<tr>
<td><?php echo $row['product_id']; ?></td>
<td><?php echo $row['company_name']; ?></td>
<td><?php echo $row['gtin_no']; ?></td>
<td><?php echo $row['product_name']; ?></td>
<td><?php echo $row['product_desc']; ?></td>

<td>
<a href="edit_product.php?id=<?php echo $row['product_id']; ?>">Edit</a>
</td>
</tr>

<?php } ?>

</table>