<?php
session start();

id(!isset($_session["login"]) || $_session["login"] !== true) {
    header("Location: login_form.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="eng">
<head>
        <meta charset="UTF-8">
        <title>Dashboard</title>
</head>

<?php echo $_session["username"]; ?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Document</title>
</head>
<body>
    <?php echo $_SESSION["username"]; ?>!
    <a href="logout.php"><button>Logout</button></a>
</body>
</html>
