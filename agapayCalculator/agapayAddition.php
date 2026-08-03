<!DOCTYPE html>
<html>
<head>
	<title>ADDITION</title>
	<style>
		body{
			background-color: goldenrod;
		}
		label{
			color:green;
			font-size: 20px;
		}
		h1{
			color:blue;
		}
	</style>
</head>
<body>
	<div class = "whole-page">
		<h1>ADDITION</h1>
		<form action="agapayAddition.php" method="POST">
			<h2>
			<table>
				<tr>
					<td><label>First Number :</label></td>
					<td><input type="number" name="agapaynum1" placeholder="First Number" required value=""></td>
				</tr>
				<tr>
					<td><label>Second Number :</label></td>
					<td><input type="number" name="agapaynum2" placeholder="Second Number" required value=""></td>
				</tr>
				<tr>
					<td>
						<button style="background-color: cadetblue; color: white;">Compute</button>
					</td>
				</tr>
				<tr>
					<td><label>The sum of two numbers is:</label></td>
					<td><input type="number" name="result"></td>
				</tr>
			</table>
		</h2>
		</form>
	</div>
	<?php
	?>
</body>
</html>