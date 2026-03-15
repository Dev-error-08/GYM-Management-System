<html>
<head>
	<title>DELETE Data</title>
	<style type='text/css'>
font
{
      font-size:60px;
      text-shadow:2px 2px 5px red;
}
</style>
</head>



<?php
//including the database connection file
include("config.php");
include("index.html");

//getting id of the data from url
$id = $_GET['id'];

//deleting the row from table
$result = mysqli_query($mysqli, "DELETE  FROM member WHERE id=$id");

//redirecting to the display page (index.php in our case)
header("Location:index1.php");
?>

