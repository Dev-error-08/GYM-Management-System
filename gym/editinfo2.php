<?php
//including the database connection file
include_once("config.php");
include("index.html");

//fetching data in descending order (lastest entry first)
//$result = mysql_query("SELECT * FROM users ORDER BY id DESC"); // mysql_query is deprecated
$result = mysqli_query($mysqli, "SELECT * FROM member ORDER BY id "); // using mysqli_query instead
?>

<html>
<head>	
	<title>Homepage</title>
	<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #fafafa;
        padding: 10px;
    }
    table {
        width: 90%;
        margin: auto;
        border-collapse: collapse;
        background: white;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    table th {
        background: linear-gradient(to right, #4caf50, #2e7d32);
        color: #fff;
        padding: 10px;
        text-transform: uppercase;
    }
    table td {
        padding: 10px;
        text-align: center;
    }
    table tr:nth-child(even) {
        background-color: #f9f9f9;
    }
    table tr:hover {
        background-color: #f1f1f1;
        cursor: pointer;
    }
    a {
        font-size: 14px;
        color: #4CAF50;
        text-decoration: none;
        font-weight: bold;
    }
    a:hover {
        color: #388e3c;
    }
</style>
</head>

<body background="images/b4.jpg">
<font><center>EDIT MEMBER INFORMATION</center></font>


	<table width='90%' border=2>

	<tr bgcolor='#CCCCCC'>
		<td>Member Code</td>
		<td>Member Name</td>
		<td>Date Of Birth</td>
		<td>Age</td>
		<td>Package</td>
		<td>Mobile NO.</td>
		<td>Update</td>
	</tr>
	<?php 
	//while($res = mysql_fetch_array($result)) { // mysql_fetch_array is deprecated, we need to use mysqli_fetch_array 
	while($res = mysqli_fetch_array($result)) 
	{ 		
		echo "<tr>";
		echo "<td>".$res['memcode']."</td>";
		echo "<td>".$res['name']."</td>";
		echo "<td>".$res['dob']."</td>";	
		echo "<td>".$res['age']."</td>";
		echo "<td>".$res['package']."</td>";
		echo "<td>".$res['mobno']."</td>";	
		echo "<td><a href=\"edit1.php?id=$res[id]\">Edit</a> | <a href=\"delete1.php?id=$res[id]\" onClick=\"return confirm('Are you sure you want to delete?')\">Delete</a></td>";		
	}
	?>
	</table>
</body>
</html>
