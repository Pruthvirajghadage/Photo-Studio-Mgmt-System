<?php
$sessionType=$_POST['sessionType'];
$sessionDate=$_POST['sessionDate'];
$additionalInfo=$_POST['additionalInfo'];

echo"sessionType  ",$sessionType;
echo"sessionDate  ",$sessionDate;
echo"additionalInfo  ",$additionalInfo;
echo"<br>";

if(!empty($sessionType) || !empty($sessionDate) || !empty($additionalInfo))
{
	$host="localhost";
	$dbusername="root";
	$dbpass="";
	$dbname="photostudio";
	
	$conn = new mysqli("localhost", "root", "", "photostudio", 3307);
	
	if(mysqli_connect_error())
	{
		die('connect Error('.mysqli_connect_errno().')'.mysqli_connect_error());
	}
	else
	{
			$insert="insert into booking(sessionType,sessionDate,additionalInfo) 
			values('$sessionType','$sessionDate','$additionalInfo')";
			
			if($conn->query($insert))
			{
				echo'<script>alert(" Your Session is Booked...")</script>';
				include "payment.html";

			}
			else
			{
				echo"Error: ". $insert . "</br>" . $conn->error;
			}
			$conn->close();
	}
}
else
{
		echo"Information should field....";
}
?>