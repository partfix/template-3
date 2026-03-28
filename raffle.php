<?php
include 'conn.php';

$students = [];
//$numWinners = 2;

if(isset($_POST['campus'])){
    $campus = $_POST['campus'];

    if($campus == ''){
        $result = mysqli_query($conn, "SELECT * FROM registration WHERE attended='Yes'");
    } else {
        $result = mysqli_query($conn, "SELECT * FROM registration WHERE attended='Yes' AND campus='$campus'");
    }

    while($row = mysqli_fetch_assoc($result)){
        $students[] = $row;
    }

    if(count($students) > 0){
        $winner = $students[array_rand($students)];
    }

    //if(count($students) >= $numWinners){
    //$keys    = array_rand($students, $numWinners);
    //$winners = array_map(fn($k) => $students[$k], $keys);
    //}
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Raffle</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Raffle</h2>

<form method="POST">
    Select Campus:<br><br>
    <input type="checkbox" name="campus" value=""> All<br>
    <input type="checkbox" name="campus" value="University of Cebu-Main"> University of Cebu-Main<br>
    <input type="checkbox" name="campus" value="University of Cebu-Banilad"> University of Cebu-Banilad<br>
    <input type="checkbox" name="campus" value="University of Cebu-LM"> University of Cebu-LM<br>
    <input type="checkbox" name="campus" value="University of Cebu-PT"> University of Cebu-PT<br><br>
    <button type="submit">Pick Winner</button>
</form>

<br>
<a class="back-link" href="index.php">&#8592; Back to Menu</a>

<br><br>

<?php
if(isset($winner)){
    echo "<div class='winner-box'>";
    echo "<h3>CONGRATULATIONS!!!</h3>";
    echo "<p>ID: " . $winner['IdNum'] . "</p>";
    echo "<p>Name: " . $winner['studFName'] . " " . $winner['studLName'] . "</p>";
    echo "<p>Campus: <b>" . $winner['campus'] . "</b></p>";
    echo "</div>";
} else if(isset($_POST['campus'])){
    echo "<p class='msg-error'>No attendees found.</p>";
}
?>

<?php
// UPDATED - loops through all winners
//if(isset($winners)){
//    foreach($winners as $winner){
//        echo "<div class='winner-box'>";
//       echo "<h3>CONGRATULATIONS!!!</h3>";
//        echo "<p>ID: " . $winner['IdNum'] . "</p>";
//        echo "<p>Name: " . $winner['studFName'] . " " . $winner['studLName'] . "</p>";
//        echo "<p>Campus: <b>" . $winner['campus'] . "</b></p>";
//        echo "</div><br>";
//    }
//} else if(isset($_POST['campus'])){
//    echo "<p class='msg-error'>No attendees found.</p>";
//}
?>

</body>
</html>
