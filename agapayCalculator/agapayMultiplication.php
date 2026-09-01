<!DOCTYPE html>
<html>
<head>
	<title>MULTIPLICATION</title>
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
		<?php
		if($_SERVER["REQUEST_METHOD"] === "POST"){
			$agapaynum1 = $_POST['agapaynum1'];
			$agapaynum2 = $_POST['agapaynum2'];

			if(is_numeric($agapaynum1) && is_numeric($agapaynum2)){
				$result = $agapaynum1 * $agapaynum2;
			}else{
				$result = "Please enter a number.";
			}

		}

	?>

	<div class = "whole-page">
		<h1>MULTIPLICATION</h1>
		<form action="agapayMultiplication.php" method="POST">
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
					<td><label>The Product of two numbers is:</label></td>
					<td><input type="number" name="result" value = "<?php echo isset($result) ? $result : "" ?>" readonly></td>
				</tr>
			</table>
		</h2>
		</form>
	</div>
	<?php
	?>
</body>
</html>