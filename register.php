<?php
$Fname=$_POST['Fname'];
$Lname=$_POST['Lname'];
$Email=$_POST['Email'];
$MobileNo=$_POST['MobileNo'];
$Password=$_POST['Password'];

if(!empty($Password) || !empty($Lname) || !empty($Email) || !empty($MobileNo) || !empty($Password))
{
	$host="localhost";
	$dbusername="root";
	$dbpass="";
	$dbname="photostudio";
	
	$conn = new mysqli($host, $dbusername, $dbpass, $dbname, 3307);
	
	if(mysqli_connect_error())
	{
		die('connect Error('.mysqli_connect_errno().')'.mysqli_connect_error());
	}
	else
	{
			$insert="insert into register(Fname,Lname,Email,MobileNo,Password) 
			values('$Fname','$Lname','$Email','$MobileNo','$Password')";
			
			if($conn->query($insert))
			{
				echo"Record sucessfully Registered..";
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