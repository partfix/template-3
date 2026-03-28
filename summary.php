<?php
include 'conn.php';

$result = mysqli_query($conn, "
    SELECT 
        campus,
        COUNT(*) as totalStudents,
        SUM(attended='Yes') as attendedCount,
        SUM(amountPaid) as totalMoney
    FROM registration
    GROUP BY campus
");

$totalStudents = 0;
$totalAttended = 0;
$totalMoney    = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Summary Report</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Summary Report</h2>

<table>
<tr>
    <th>Campus</th>
    <th>Total Students</th>
    <th>Attended</th>
    <th>Total Collection</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){
    $totalStudents += $row['totalStudents'];
    $totalAttended += $row['attendedCount'];
    $totalMoney    += $row['totalMoney'];
?>
<tr>
    <td><?php echo $row['campus']; ?></td>
    <td><?php echo $row['totalStudents']; ?></td>
    <td><?php echo $row['attendedCount']; ?></td>
    <td><?php echo $row['totalMoney']; ?></td>
</tr>
<?php } ?>
</table>

<br>

<div class="totals">
    <h3>Overall Total</h3>
    Total Students:   <?php echo $totalStudents; ?><br>
    Total Attended:   <?php echo $totalAttended; ?><br>
    Total Collection: <?php echo $totalMoney; ?>
</div>

<br><br>
<a class="back-link" href="index.php">&#8592; Back to Menu</a>

</body>
</html>
