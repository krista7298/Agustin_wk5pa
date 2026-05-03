<?php
// Krista Agustin - Week 5 Performance Assessment

session_start();

// Get stored values
$name = isset($_COOKIE['name']) ? $_COOKIE['name'] : "No name stored";
$dob = isset($_SESSION['dob']) ? $_SESSION['dob'] : "No DOB stored";
?>

<html>
<head>
    <title>Krista Agustin Wk 5 Performance Assessment</title>
</head>

<body>
    <h2>Stored Information</h2>

    <p>Name: <?php echo $name; ?></p>
    <p>Date of Birth: <?php echo $dob; ?></p>

    <br>

    <a href="data_entry.php">Back to Entry Page</a>
</body>
</html>