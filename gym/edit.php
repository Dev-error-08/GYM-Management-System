<?php
// including the database connection file
include_once("config.php");
if(isset($_POST['update']))
{	
	$id = mysqli_real_escape_string($mysqli, $_POST['id']);
	$gcode = mysqli_real_escape_string($mysqli, $_POST['t1']);
	$gnam = mysqli_real_escape_string($mysqli, $_POST['t2']);
	$gadd = mysqli_real_escape_string($mysqli, $_POST['t3']);
	$gtyp = mysqli_real_escape_string($mysqli, $_POST['t4']);
		
		//updating the table
		$result = mysqli_query($mysqli, "UPDATE gym SET gymcode='$gcode',gymname='$gnam',address='$gadd',type='$gtyp' WHERE id=$id");
		
		//redirectig to the display page. In our case, it is index.php
		header("Location: index.php");
}

?>
<?php
//getting id from url
$id = $_GET['id'];

//selecting data associated with this particular id
$result = mysqli_query($mysqli, "SELECT * FROM gym WHERE id=$id");

while($res = mysqli_fetch_array($result))
{
	
	$gcode = $res['gymcode'];
	$gnam = $res['gymname'];
	$gadd = $res['address'];
	$gtyp = $res['type'];
	
}
?>
<html>
<head>	
	<title>Edit Data</title>
</head>

<body>
	<a href="index.php">Home</a>
	<br/><br/>
	
	<form name="form1" method="post" action="edit.php">
		<table border="0">
					
			
			<tr> 
				<td>Gym code</td>
				<td><input type="text" name="t1" value="<?php echo $gcode;?>"></td>
			</tr>
			<tr> 
				<td>Name</td>
				<td><input type="text" name="t2" value="<?php echo $gnam;?>"></td>
			</tr>
			<tr> 
				<td>Address</td>
				<td><input type="text" name="t3" value="<?php echo $gadd;?>"></td>
			</tr>
			<tr> 
				<td>Type</td>
				<td><input type="text" name="t4" value="<?php echo $gtyp;?>"></td>
			</tr>
			<tr>
				<td><input type="hidden" name="id" value=<?php echo $_GET['id'];?>></td>
				<td><input type="submit" name="update" value="Update"></td>
			</tr>
		</table>
	</form>
</body>
</html>
