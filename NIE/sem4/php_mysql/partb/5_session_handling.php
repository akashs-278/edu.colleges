<!-- own code -->


<?php
session_start();

$_SESSION['username'] = "Rahul";
$_SESSION['role'] = "Student";

echo "Username: " . $_SESSION['username'] . "<br>";
echo "User Role: " . $_SESSION['role'];
?>
