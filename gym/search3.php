<html>
<head>
<title>Search TRAINER Information</title>
<style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .form-container {
            background-color: #ffffff;
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 100%;
            max-width: 400px;
        }

        h1 {
            font-size: 22px;
            color: #333;
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 14px;
            color: #555;
            margin-bottom: 10px;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            transition: box-shadow 0.3s ease;
        }

        input[type="text"]:focus {
            box-shadow: 0 0 10px #719ECE;
            outline: none;
        }

        input[type="submit"], input[type="reset"] {
            background-color: #4CAF50;
            color: white;
            padding: 10px 15px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            margin: 5px;
            transition: background-color 0.3s ease;
            font-size: 14px;
        }

        input[type="submit"]:hover {
            background-color: #45a049;
        }

        input[type="reset"]:hover {
            background-color: #d9534f;
        }

        a {
            display: inline-block;
            margin-top: 15px;
            font-size: 14px;
            color: #007BFF;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<center>
<h1><caption>Searching TRAINER Information</caption></h1>
<form name='form1' method='post' action='searchtrnr.php'>
<table border='1' background='C:\xampp\htdocs\project\images\p11.jpg' width='600'>
<Font color="black" size='75'>
<tr>
	<td>Enter Trainer Code</td><td align='center'><input type="text" name="f1"></td>
</tr>
</font>
<tr>
	<td  align="center"><input type="Submit" value="Submit"></td>
	<td  align="center"><input type="Reset" value="Reset"></td>
</tr>
</table>
</form>
</center>
</body>
</html>