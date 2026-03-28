<?php
include 'conn.php';

if(isset($_POST['submit'])){
    $id     = mysqli_real_escape_string($conn, $_POST['id']);
    $campus = mysqli_real_escape_string($conn, $_POST['campus']);
    $fname  = mysqli_real_escape_string($conn, $_POST['fname']);
    $lname  = mysqli_real_escape_string($conn, $_POST['lname']);
    $amount = mysqli_real_escape_string($conn, $_POST['amount']);

    $check = mysqli_query($conn, "SELECT * FROM registration WHERE idNum='$id'");

    if(mysqli_num_rows($check) > 0){
        $error = "Error: ID already registered!";
    } else {
        $sql = "INSERT INTO registration (idNum, campus, studFName, studLName, amountPaid, attended) VALUES ('$id','$campus','$fname','$lname','$amount','No')";

        if(mysqli_query($conn, $sql)){
            header("Location: studRegistration.php?success=1");
            exit();
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Student Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Student Registration</h2>

<?php if(isset($_GET['success'])){ echo "<p class='msg-success'>Registered Successfully!</p>"; } ?>
<?php if(isset($error)){ echo "<p class='msg-error'>$error</p>"; } ?>

<form method="POST">
    ID: <input type="text" name="id"><br><br>
    Campus:
    <select name="campus">
        <option value="University of Cebu-Main">University of Cebu-Main</option>
        <option value="University of Cebu-Banilad">University of Cebu-Banilad</option>
        <option value="University of Cebu-LM">University of Cebu-LM</option>
        <option value="University of Cebu-PT">University of Cebu-PT</option>
    </select><br><br>
    First Name: <input type="text" name="fname"><br><br>
    Last Name:  <input type="text" name="lname"><br><br>
    Amount:     <input type="text" name="amount"><br><br>
    <button type="submit" name="submit">Register</button>
</form>

<br>
<a class="back-link" href="index.php">&#8592; Back to Menu</a>

<h3>Registered Students</h3>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Campus</th>
    <th>Amount</th>
    <th>Actions</th>
</tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM registration");
if(mysqli_num_rows($result) == 0){
    echo "<tr><td colspan='5'>No records found</td></tr>";
} else {
    while($row = mysqli_fetch_assoc($result)){
?>
<tr>
    <td><?php echo $row['IdNum']; ?></td>
    <td><?php echo $row['studFName'] . " " . $row['studLName']; ?></td>
    <td><?php echo $row['campus']; ?></td>
    <td><?php echo $row['amountPaid']; ?></td>
    <td>
        <a href="edit.php?id=<?php echo $row['IdNum']; ?>">Edit</a> |
        <a href="delete.php?id=<?php echo $row['IdNum']; ?>">Delete</a>
    </td>
</tr>
<?php 
    }
}
?>
</table>

</body>
</html>
