<?php
include "db.php";

header("Content-Type: application/json");

$gtin = $_GET['gtin'];

$sql = "SELECT product.product_id, company.company_name,
        product.gtin_no, product.product_name, product.product_desc
        FROM product
        LEFT JOIN company ON product.company_id = company.company_id
        WHERE product.gtin_no='$gtin'";

$result = $conn->query($sql);

if($result->num_rows > 0){
    echo json_encode($result->fetch_assoc(), JSON_PRETTY_PRINT);
}else{
    echo json_encode(["message"=>"Product not found"], JSON_PRETTY_PRINT);
}
?>