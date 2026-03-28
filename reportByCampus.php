<?php
include 'conn.php';

$query = "SELECT * FROM registration";

if(isset($_POST['filter']) && $_POST['campus'] != ''){
    $campus = $_POST['campus'];
    $query  = "SELECT * FROM registration WHERE campus='$campus'";
}

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Report By Campus</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Report By Campus</h2>

<form method="POST">
    Select Campus:
    <select name="campus">
        <option value="">All</option>
        <option value="University of Cebu-Main">University of Cebu-Main</option>
        <option value="University of Cebu-Banilad">University of Cebu-Banilad</option>
        <option value="University of Cebu-LM">University of Cebu-LM</option>
        <option value="University of Cebu-PT">University of Cebu-PT</option>
    </select>
    <button name="filter">Generate</button>
</form>

<br>
<a class="back-link" href="index.php">&#8592; Back to Menu</a>

<br><br>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Campus</th>
    <th>Amount</th>
    <th>Attended</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>
    <td><?php echo $row['IdNum']; ?></td>
    <td><?php echo $row['studFName'] . " " . $row['studLName']; ?></td>
    <td><?php echo $row['campus']; ?></td>
    <td><?php echo $row['amountPaid']; ?></td>
    <td><?php echo $row['attended']; ?></td>
</tr>
<?php } ?>
</table>

</body>
</html>
