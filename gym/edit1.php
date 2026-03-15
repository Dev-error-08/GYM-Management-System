<?php
// including the database connection file
include_once("config.php");

if(isset($_POST['update']))
{	
	$id = mysqli_real_escape_string($mysqli, $_POST['id']);
	$mcd = mysqli_real_escape_string($mysqli, $_POST['t1']);
	$nam = mysqli_real_escape_string($mysqli, $_POST['t2']);
	$db = mysqli_real_escape_string($mysqli, $_POST['t3']);
	$ag = mysqli_real_escape_string($mysqli, $_POST['t4']);
	$pkg = mysqli_real_escape_string($mysqli, $_POST['t5']);
	$mob = mysqli_real_escape_string($mysqli, $_POST['t6']);
	
		//updating the table
		$result = mysqli_query($mysqli, "UPDATE member SET memcode='$mcd',name='$nam',dob='$db',age='$ag',package='$pkg',mobno='$mob' WHERE id=$id");
		
		//redirectig to the display page. In our case, it is index.php
		header("Location: index1.php");
	}

?>
<?php
//getting id from url
$id = $_GET['id'];

//selecting data associated with this particular id
$result = mysqli_query($mysqli, "SELECT * FROM member WHERE id=$id");

while($res = mysqli_fetch_array($result))
{
	
	$mcd = $res['memcode'];
	$nam = $res['name'];
	$db = $res['dob'];
	$ag= $res['age'];
	$pkg = $res['package'];
	$mob = $res['mobno'];
	
}
?>
<html>
<head>	
	<title>Edit Data</title>
</head>

<body>
	<a href="index1.php">Home</a>
	<br/><br/>
	
	<form name="form1" method="post" action="edit1.php">
		<table border="0">
					
			
			<tr> 
				<td>Member code</td>
				<td><input type="text" name="t1"  value="<?php echo $mcd;?>"></td>
			</tr>
			<tr> 
				<td>Name</td>
				<td><input type="text" name="t2" value="<?php echo $nam;?>"></td>
			</tr>
			<tr> 
				<td>Date of Birth</td>
				<td><input type="text" name="t3" value="<?php echo $db;?>"></td>
			</tr>
			<tr> 
				<td>Age</td>
				<td><input type="text" name="t4" value="<?php echo $ag;?>"></td>
			</tr>
			<tr> 
				<td>Package</td>
				<td><input type="text" name="t5" value="<?php echo $pkg;?>"></td>
			</tr>
			<tr> 
				<td>Mobile No</td>
				<td><input type="text" name="t6" value="<?php echo $mob;?>"></td>
			</tr>
						
			<tr>
				<td><input type="hidden" name="id" value=<?php echo $_GET['id'];?>></td>
				<td><input type="submit" name="update" value="Update"></td>
			</tr>
		</table>
	</form>
</body>
</html>
