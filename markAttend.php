v<?php
include 'conn.php';

$id = $_GET['id'];

// REVERT: uncomment the block below to enable toggle behavior
 if(isset($_GET['revert']) && $_GET['revert'] == 1){
    mysqli_query($conn, "UPDATE registration SET attended='No' WHERE idNum='$id'");
 } else {
    mysqli_query($conn, "UPDATE registration SET attended='Yes' WHERE idNum='$id'");
 }

// ORIGINAL: mark as attended only (comment this out when using the revert block above)
//mysqli_query($conn, "UPDATE registration SET attended='Yes' WHERE idNum='$id'");

header("Location: attendance.php");
?>