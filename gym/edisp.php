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
<title>Displaying Information of Member</title>
<style>
    body {
        background-color: #f4f4f9; /* Neutral background */
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 20px;
        color: #333;
    }

    table {
        width: 90%;
        margin: 20px auto;
        border-collapse: collapse;
        background: white;
        box-shadow: 0 4px 8px rgba(52, 176, 21, 0.1);
        border-radius: 10px;
        overflow: hidden;
    }

    table caption {
        font-size: 28px;
        font-weight: bold;
        color: #444;
        margin-bottom: 15px;
        text-transform: uppercase;
    }

    table th, table td {
        padding: 15px;
        text-align: left;
        font-size: 16px;
    }

    table th {
        background-color: #4CAF50; /* Green header */
        color: white;
        text-transform: uppercase;
    }

    table tr:nth-child(even) {
        background-color: #f9f9f9; /* Alternate row coloring */
    }

    table tr:hover {
        background-color: #f1f1f1; /* Highlight row on hover */
    }

    table td {
        border-bottom: 1px solid #ddd; /* Subtle separation between rows */
    }

    center {
        margin-top: 20px;
    }

    font {
        font-size: 36px;
        color: #333;
        text-shadow: 2px 2px 3px #aaa; /* Subtle shadow */
    }
</style>
</head>
<body background="images\f13.jpg" text="black">
<center>
<?php
$con=mysqli_connect("localhost","root","");
if(!$con)
{
die("could not connect a database:".mysql_error());
}
//mysql_select_db("bshop",$con);


echo "<table border='1' width='90%'  background='images\f19.jpg'>
<caption><font><center>LIST OF MEMBER</font></center></caption><br/><br/><tr>
		<td>Member Code</td>
		<td>Name</td>
		<td>Date of Birth</td>
		<td>Age</td>
		<td>Package</td>
		<td>Mobile No</td>
</tr>";

while($res=mysqli_fetch_array($result))
{
		
		echo "<tr>";
		echo "<td>".$res['memcode']."</td>";
		echo "<td>".$res['name']."</td>";
		echo "<td>".$res['dob']."</td>";	
		echo "<td>".$res['age']."</td>";
		echo "<td>".$res['package']."</td>";
		echo "<td>".$res['mobno']."</td>";	
}
echo "</table>";

mysqli_close($con);
?>
</center>
</body>
</html>

