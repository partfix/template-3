<?php
include 'conn.php';

if(isset($_POST['check'])){
    $id    = $_POST['id'];
    $check = mysqli_query($conn, "SELECT * FROM registration WHERE idNum='$id'");

    if(mysqli_num_rows($check) == 0){
        $msg     = "ID NOT REGISTERED";
        $msgType = "error";
    } else {
        $row = mysqli_fetch_assoc($check);

        if($row['attended'] == "Yes"){
            $msg     = "ALREADY ATTENDED";
            $msgType = "error";
        } else {
            mysqli_query($conn, "UPDATE registration SET attended='Yes' WHERE idNum='$id'");
            $msg     = "Attendance Recorded!";
            $msgType = "success";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Attendance</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Attendance</h2>

<?php if(isset($msg)){ echo "<p class='msg-$msgType'>$msg</p>"; } ?>

<form method="POST">
    Enter ID: <input type="text" name="id">
    <button name="check">Submit</button>
</form>

<br>
<a class="back-link" href="index.php">&#8592; Back to Menu</a>

<br><br>

<?php
$result = mysqli_query($conn, "SELECT * FROM registration");
?>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Campus</th>
    <th>Amount</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>
    <td><?php echo $row['IdNum']; ?></td>
    <td><?php echo $row['studFName'] . " " . $row['studLName']; ?></td>
    <td><?php echo $row['campus']; ?></td>
    <td><?php echo $row['amountPaid']; ?></td>
    <td>
        <?php if($row['attended'] == "No"){ ?>
            <a href="markAttend.php?id=<?php echo $row['IdNum']; ?>">Attend</a>
        <?php } else { ?>
            Attended
            <?php /* | <a href="markAttend.php?id=<?php echo $row['IdNum']; ?>&revert=1">Revert</a> */ ?>
        <?php } ?>
    </td>
</tr>
<?php } ?>
</table>

</body>
</html>