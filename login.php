<?php
session_start();
include "db.php";

if(isset($_POST['password'])){
    $password = $_POST['password'];

    $sql = "SELECT * FROM admin WHERE password='$password'";
    $result = $conn->query($sql);

    if($result->num_rows > 0){
        $_SESSION['admin'] = true;
        header("Location: dashboard.php");
    } else {
        echo "Wrong Password";
    }
}
?>

<form method="POST">
<h2>Admin Login</h2>
<input type="password" name="password" placeholder="Enter Password">
<button type="submit">Login</button>
</form>