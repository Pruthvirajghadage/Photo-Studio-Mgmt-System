<?php
$host = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "photostudio";

$conn = new mysqli($host, $dbusername, $dbpassword, $dbname, 3307);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM register";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Customers</title>
    <link rel="stylesheet" href="admincoustomer.css">
</head>
<body>

<header>
    <h1>Admin Customers</h1>
</header>

<div class="container">
    <h2>Customer List</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Mobile Number</th>
            </tr>
        </thead>

        <tbody>

        <?php
        if ($result->num_rows > 0) {

            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>".$row['id']."</td>
                        <td>".$row['Fname']."</td>
                        <td>".$row['Lname']."</td>
                        <td>".$row['Email']."</td>
                        <td>".$row['MobileNo']."</td>
                      </tr>";
            }

        } else {
            echo "<tr><td colspan='5'>No Customers Found</td></tr>";
        }
        ?>

        </tbody>
    </table>
</div>

</body>
</html>

<?php
$conn->close();
?>