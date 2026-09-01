<!DOCTYPE html>
<html>
<head>
	<title>ADMIN LOGIN</title>
    <link rel="stylesheet" href="../design/agapayLogin.css">
</head>
<body>

	<form action="../server/agapayAdminLogin.php" method="POST" autocomplete="OFF">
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
		
		<button class = "agapayLogIn" name="agapayAdminLogin">LOGIN</button>
		<button class = "agapayClear" name="clear">CLEAR</button>
    </form>
</body>
</html>