<?php

$host = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "photostudio";

$conn = new mysqli($host, $dbusername, $dbpassword, $dbname, 3307);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['username'];
    $password = $_POST['password'];

    // 🔥 REGISTER table se check karo
    $sql = "SELECT * FROM register WHERE Email='$email' AND Password='$password'";
    $result = $conn->query($sql);

if ($result->num_rows > 0) {

    header("Location: homepage.html");
    exit();

} else {

    echo '<script>alert("Invalid Email or Password")</script>';
}
}

$conn->close();
?>