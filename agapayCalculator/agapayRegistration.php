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
		.agapayRegister{
			background-color: cyan; border-color:green;
			color:white; font-size:20px; width:150px; height:40px;
		}
	</style>
</head>
<body>

	<form class="" action="agapayInsert.php" method="POST" autocomplete="OFF">
		
	<h1>REGISTRATION FORM</h1>
	
	<h2>
		<table>
			<tr>
				<td><label>Full Name</label></td>
				<td> <label for="agapayBlankName"><label></td>
				<td> <input type="text" id="agapayFname" name="agapayFname" required value=""></td>
				<td><input type="text" id="agapayLname" name="agapayLname" required value=""></td>
			</tr>

			<tr>
				<td> <label for="agapayBlankName"><label></td>
				<td> <label for="agapayBlankName"><label></td>
				<td><label for="agapayFname">First Name</label></td>
				<td><label for="agapayLname">Last Name</label></td>
			</tr>

			<tr>
				<td><label>E-Mail</label></td>
				<td> <label for="agapayBlankName"><label></td>
				<td><input type="email" id="agapayEmail" name="agapayEmail" required value=""></td>
				<td> <label for="agapayBlankName"><label></td>
			</tr>
			<tr>
				<td><label>Username</label></td>
				<td> <label for="agapayBlankName"><label></td>
				<td><input type="text" id="agapayUsername" name="agapayUsername" required value=""></td>
				<td> <label for="agapayBlankName"><label></td>
			</tr>
			<tr>
				<td><label>Password</label></td>
				<td> <label for="agapayBlankName"><label></td>
				<td><input type="Password" id="agapayPassword" name="agapayPassword" required value=""></td>
				<td> <label for="agapayBlankName"><label></td>
			</tr>
			<tr>
				<td><label>Confirm Password</label></td>
				<td> <label for="agapayBlankName"><label></td>
				<td><input type="Password" id="agapayConPassword" name="agapayConPassword" required value=""></td>
				<td> <label for="agapayBlankName"><label></td>
			</tr>
			<tr>
				<td><label>Phone Number</label></td>
				<td> <label for="agapayBlankName"><label></td>
				<td><input type="number" id="agapayPhoneNumber" name="agapayPhoneNumber" required value=""></td>
				<td> <label for="agapayBlankName"><label></td>
			</tr>
			<tr>
				<td><label>Address</label></td>
				<td> <label for="agapayBlankName"><label></td>
				<td><input type="text" id="agapayStressAdd" name="agapayStressAdd" required value=""></td>
				<td><input type="text" id="agapayBarangay" name="agapayBarangay" required value=""></td>
			</tr>
			<tr>
				<td> <label for="agapayBlankName"><label></td>
				<td> <label for="agapayBlankName"><label></td>
				<td><label for="agapayFname">Stress Add</label></td>
				<td><label for="agapayLname">Barangay</label></td>
			</tr>
			<tr>
				<td> <label for="agapayBlankName"><label></td>
				<td> <label for="agapayBlankName"><label></td>
				<td><input type="text" id="agapayCity" name="agapayCity" required value=""></td>
				<td><input type="text" id="agapayStateProvince" name="agapayStateProvince" required value=""></td>
			</tr>
			<tr>
				<td> <label for="agapayBlankName"><label></td>
				<td> <label for="agapayBlankName"><label></td>
				<td><label for="agapayFname">City</label></td>
				<td><label for="agapayLname">State/Province</label></td>
			</tr>
			<tr>
				<td> <label for="agapayBlankName"><label></td>
				<td> <label for="agapayBlankName"><label></td>
				<td><input type="text" id="agapayZipCode" name="agapayZipCode" required value=""></td>
				<td><input type="text" id="agapayCountry" name="agapayCountry" required value=""></td>
			</tr>
			<tr>
				<td> <label for="agapayBlankName"><label></td>
				<td> <label for="agapayBlankName"><label></td>
				<td><label for="agapayFname">Zip Code</label></td>
				<td><label for="agapayLname">Country</label></td>
			</tr>
		</table>
	</h2>
		<a href = "agapayLogin.php"><button type="submit" class="agapayRegister" name="agapayRegister">REGISTER</button></a>
		<button type="reset" class="agapayClear">
		    CLEAR
		</button>
    </form>
</body>
</html>