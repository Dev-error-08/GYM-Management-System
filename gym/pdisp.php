<?php
//including the database connection file
include_once("config.php");
include("index.html");

//fetching data in descending order (lastest entry first)
$result = mysqli_query($mysqli, "SELECT * FROM payment ORDER BY id DESC"); 
?>
<html>
<head>
<title>Displaying Information of Payment</title>
<style>
    body {
        background-color: #f4f4f9;
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 20px;
        color: #333;
    }
    
    .add-button {
        display: inline-block;
        background-color: #4CAF50;
        color: white;
        padding: 12px 25px;
        text-align: center;
        text-decoration: none;
        font-weight: bold;
        border-radius: 5px;
        margin: 20px 0;
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }

    .add-button:hover {
        background-color: #45a049;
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
        background-color: #4CAF50;
        color: white;
        text-transform: uppercase;
    }

    table tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    table tr:hover {
        background-color: #f1f1f1;
    }

    table td {
        border-bottom: 1px solid #ddd;
    }

    center {
        margin-top: 20px;
    }

    font {
        font-size: 36px;
        color: #333;
        text-shadow: 2px 2px 3px #aaa;
    }
</style>
</head>
<body background="images\f13.jpg" text="black">
<?php
// Check if connection was successful
if(mysqli_connect_errno()) {
    die("Database connection failed: " . mysqli_connect_error());
}

echo "<table border='1' width='90%' background='images\f19.jpg'>
<caption><font><center>GYM Payment DETAILS</font></center></caption><br/><br/>
<tr>
    <th>Payment Code</th>
    <th>Amount</th>
    <th>Payment Date</th>
</tr>";

if(mysqli_num_rows($result) > 0) {
    while($res = mysqli_fetch_array($result)) {
        echo "<tr>";
        echo "<td>".htmlspecialchars($res['paycode'])."</td>";
        echo "<td>".htmlspecialchars($res['amount'])."</td>";    
        echo "<td>".htmlspecialchars($res['paydt'])."</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='3' style='text-align:center;'>No payment records found</td></tr>";
}

echo "</table>";

mysqli_close($mysqli);
?>
</center>
</body>
</html>