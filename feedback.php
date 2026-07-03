<?php
$name=$_POST['name'];
$email=$_POST['email'];
$feedbackType=$_POST['feedbackType'];
$feedback=$_POST['feedback'];

echo"name  ",$name;
echo"email  ",$email;
echo"feedbackType  ",$feedbackType;
echo"feedback  ",$feedback;
echo"<br>";


if(!empty($name) || !empty($email) || !empty($feedbackType) || !empty($feedback))
{
	$host="localhost";
	$dbusername="root";
	$dbpass="";
	$dbname="photostudio";
	
	$conn= new mysqli($host,$dbusername,$dbpass,$dbname);
	
	if(mysqli_connect_error())
	{
		die('connect Error('.mysqli_connect_errno().')'.mysqli_connect_error());
	}
	else
	{
			$insert="insert into feedback(name,email,feedbackType,feedback) 
			values('$name','$email','$feedbackType','$feedback')";
			
			if($conn->query($insert))
			{
				echo"Record sucessfully Saved...";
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