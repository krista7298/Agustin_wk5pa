<?php
// Krista Agustin - Week 5 Performance Assessment

session_start();

// Set default values
$name = "";
$dob = "";

// If cookie exists, load it
if (isset($_COOKIE['name'])) {
    $name = $_COOKIE['name'];
}

// If session exists, load it
if (isset($_SESSION['dob'])) {
    $dob = $_SESSION['dob'];
}

// If form submitted
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $dob = $_POST['dob'];

    // Store in cookie (1 hour)
    setcookie("name", $name, time() + 3600, "/");

    // Store in session
    $_SESSION['dob'] = $dob;
}
?>

<html>
<head>
    <title>Krista Agustin Wk 5 Performance Assessment</title>
</head>

<body>
    <h2>Store your name in a cookie and birthdate in the Session</h2>

    <form method="POST">
        <p>
            Name:
            <input type="text" name="name" value="<?php echo $name; ?>">
        </p>

        <p>
            Date of Birth:
            <input type="text" name="dob" value="<?php echo $dob; ?>">
        </p>

        <input type="submit" name="submit" value="Submit">
    </form>

    <br>

    <a href="data_display.php">Show Data Display Page</a>
</body>
</html>
