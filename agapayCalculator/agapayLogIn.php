<!DOCTYPE html>
<html>
<head>
	<title>AGAPAY MAIN PAGE</title>

	<style>
		body{background-color: goldenrod;}
		
	h1{color: blue;}
	
	h1{font-family: Tahoma;}
	
	h1{text-align: left;}
	
	h1{font-size: 40px;}
	
	h2{color: green;}
	
	h2{font-family: Montserrat;}
	
	h2{text-align: left;}
	
	h2{font-size: 25px;}
	
	p{color: whitesmoke;}
	
	p{font-family: Arial;}
	
	p{text-align: left;}
	
	p{font-size: 25px;}
	
		.center {text-align:center}
		.agapayClear{
			background-color: green; border-color:green;
			color:white; font-size:20px; width:150px; height:40px;
		}
		.agapayLogIn{
			background-color: red; border-color:green;
			color:white; font-size:20px; width:150px; height:40px;
		}
	</style>
</head>
<body>

	<?php
		include_once("agapayLoginFunction.php");
	?>

	<form method="POST">

	<h1>LOGIN FORM</h1>
	
	<h2>
		<table>
			<tr>
				<td><label>Username</label></td>
				<td> <input type="text" id="agapayUsername" name="agapayUsername" required value=""></td>
			</tr>

			<tr>
				<td><label>Password</label></td>
				<td> <input type="Password" id="agapayPassword" name="agapayPassword" required value=""></td>
			</tr>
		</table>
	</h2>
	
	<button class = "agapayLogIn" name="agapayLogin">LOGIN</button>
	<button class = "agapayClear">CLEAR</button>
	<br>
	<br>
	<br>
	<a href = "agapayRegistration.php" <h2><b>REGISTRATION<b></h2> 
</form>
</body>
</html>