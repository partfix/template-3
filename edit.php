<?php
include 'conn.php';

$id     = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM registration WHERE idNum='$id'");
$row    = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){
    $campus = $_POST['campus'];
    $fname  = $_POST['fname'];
    $lname  = $_POST['lname'];
    $amount = $_POST['amount'];

    mysqli_query($conn, "UPDATE registration SET 
        campus='$campus',
        studFName='$fname',
        studLName='$lname',
        amountPaid='$amount'
        WHERE idNum='$id'
    ");

    header("Location: studRegistration.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Edit Student</h2>

<form method="POST">
    Campus:
    <select name="campus">
        <option value="University of Cebu-Main" <?php if($row['campus']=="University of Cebu-Main") echo "selected"; ?>>University of Cebu-Main</option>
        <option value="University of Cebu-Banilad" <?php if($row['campus']=="University of Cebu-Banilad") echo "selected"; ?>>University of Cebu-Banilad</option>
        <option value="University of Cebu-LM" <?php if($row['campus']=="University of Cebu-LM") echo "selected"; ?>>University of Cebu-LM</option>
        <option value="University of Cebu-PT" <?php if($row['campus']=="University of Cebu-PT") echo "selected"; ?>>University of Cebu-PT</option>
    </select><br><br>
    First Name: <input type="text" name="fname" value="<?php echo $row['studFName']; ?>"><br><br>
    Last Name:  <input type="text" name="lname" value="<?php echo $row['studLName']; ?>"><br><br>
    Amount:     <input type="text" name="amount" value="<?php echo $row['amountPaid']; ?>"><br><br>
    <button name="update">Update</button>
</form>

<br>
<a class="back-link" href="studRegistration.php">&#8592; Back</a>

</body>
</html>
