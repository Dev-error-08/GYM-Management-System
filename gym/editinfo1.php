<?php
//including the database connection file
include_once("config.php");
include("index.html");

//fetching data in descending order (lastest entry first)
//$result = mysql_query("SELECT * FROM users ORDER BY id DESC"); // mysql_query is deprecated
$result = mysqli_query($mysqli, "SELECT * FROM gym ORDER BY id "); // using mysqli_query instead
?>

<html>
<head>	
	<title>Edit gym information</title>
	<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f9;
        margin: 0;
        padding: 10px;
    }
    table {
        width: 90%;
        margin: auto;
        border-collapse: collapse;
        background-color: #ffffff;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }
    table th, table td {
        text-align: center;
        padding: 10px;
        border-bottom: 1px solid #ddd;
    }
    table th {
        background-color: #4CAF50;
        color: white;
    }
    table tr:hover {
        background-color: #f1f1f1;
    }
    a {
        color: #007BFF;
        text-decoration: none;
    }
    a:hover {
        text-decoration: underline;
    }
</style><style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f9;
        margin: 0;
        padding: 20px;
    }
    table {
        width: 90%;
        margin: auto;
        border-collapse: collapse;
        background-color: #ffffff;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }
    table th, table td {
        text-align: center;
        padding: 10px;
        border-bottom: 1px solid #ddd;
    }
    table th {
        background-color: #4CAF50;
        color: white;
    }
    table tr:hover {
        background-color: #f1f1f1;
    }
    a {
        color: #007BFF;
        text-decoration: none;
    }
    a:hover {
        text-decoration: underline;
    }
</style>
</head>

<body>
<font><center>EDIT GYM INFORMATION</center></font>


	<table width='90%' border=2>

	<tr bgcolor='#CCCCCC'>
		<td>Gym Code</td>
		<td>Gym Name</td>
		<td>Address</td>
		<td>Type</td>
		<td>Update</td>
	</tr>
	<?php 
	//while($res = mysql_fetch_array($result)) { // mysql_fetch_array is deprecated, we need to use mysqli_fetch_array 
	while($res = mysqli_fetch_array($result)) 
	{ 		
		echo "<tr>";
		echo "<td>".$res['gymcode']."</td>";
		echo "<td>".$res['gymname']."</td>";
		echo "<td>".$res['address']."</td>";	
		echo "<td>".$res['type']."</td>";
		echo "<td><a href=\"edit.php?id=$res[id]\">Edit</a> | <a href=\"delete.php?id=$res[id]\" onClick=\"return confirm('Are you sure you want to delete?')\">Delete</a></td>";		
	}
?>
	</table>
</body>
</html>
