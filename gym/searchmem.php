<?php
//including the database connection file
include_once("config.php");
include("index.html");

//fetching data in descending order (lastest entry first)
//$result = mysql_query("SELECT * FROM users ORDER BY id DESC"); // mysql_query is deprecated
$result = mysqli_query($mysqli, "SELECT * FROM member where memcode='$_POST[f1]' "); // using mysqli_query instead
?>
<html>
<head>
<title>Displaying Information of Member</title>
</head>
<body background="images\f13.jpg" text="black">
<style>
    /* Body Styling */
    body {
        background-color: #f9f9f9; /* Light neutral background */
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
        padding: 20px;
    }

    /* Center container styling */
    center {
        margin-top: 20px;
    }

    /* Table Styling */
    table {
        width: 80%;
        margin: 0 auto; /* Center the table */
        border-collapse: collapse;
        background-color: #ffffff; /* White table background */
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1); /* Subtle shadow effect */
        border-radius: 10px; /* Rounded corners */
        overflow: hidden; /* Ensure proper styling for rounded corners */
    }

    /* Table Caption */
    table caption {
        font-size: 24px;
        font-weight: bold;
        color: #34495e; /* Deep gray color */
        margin-bottom: 15px;
        text-transform: uppercase; /* Capitalized text for emphasis */
    }

    /* Table Header Row */
    table tr:first-child {
        background: linear-gradient(to right, #4caf50, #2e8b57); /* Green gradient for header */
        color: #ffffff; /* White text for header */
        text-transform: uppercase; /* Uppercase headers for a clean look */
        font-weight: bold;
    }

    /* Header Cells */
    table tr:first-child td {
        padding: 15px;
        text-align: center;
        font-size: 16px;
    }

    /* Table Rows */
    table tr {
        border-bottom: 1px solid #dddddd; /* Subtle row separation */
    }

    /* Table Data Cells */
    table td {
        padding: 15px;
        font-size: 14px;
        color: #333; /* Dark text color */
        text-align: center; /* Center text for consistency */
    }

    /* Alternate Row Coloring */
    table tr:nth-child(even) {
        background-color: #f2f2f2; /* Light gray for alternate rows */
    }

    /* Row Hover Effect */
    table tr:hover {
        background-color: #f1f1f1; /* Slight highlight on hover */
        cursor: pointer; /* Pointer cursor for better interactivity */
    }

    /* Responsive Design for Mobile Screens */
    @media screen and (max-width: 768px) {
        table {
            width: 100%; /* Full width for smaller screens */
        }

        table td {
            font-size: 12px; /* Adjust font size for smaller screens */
            padding: 10px; /* Reduce padding */
        }
    }

    /* Caption Font Styling */
    font {
        font-size: 26px;
        font-weight: bold;
        color: #4caf50; /* Highlight color */
    }
</style>

<center>
<?php
$con=mysqli_connect("localhost","root","");
if(!$con)
{
die("could not connect a database:".mysqli_error());
}
//mysql_select_db("gymdb",$con);


echo "<table border='2' background='images\f19.jpg'>
<caption><font face='Franklin Gothic' size='+3' color='black'>LIST OF Member</font></caption><br/><br/>
<tr>
		<td>Member Code</td>
		<td>Member Name</td>
		<td>Date of Birth</td>
		<td>Age</td>
		<td>Package</td>
		<td>Mobile Number</td>
		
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

