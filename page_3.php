<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
	<a href="page_2.php"><button>Add New Data</button></a>
	<table border="1px">
		<tr>
			<th>Name</th>
			<th>50 Kg Bags</th>
			<th>40 Kg Bags</th>
			<th>Total Weight</th>
			<th>Total Price</th>
		</tr>
		
		<?php
			$conn=mysqli_connect('localhost','root','','farm');
			$qry="SELECT * from data";
			$result=mysqli_query($conn,$qry);
			if($result){
				while($row=mysqli_fetch_array($result)){
					?>
					<tr>
						<td><?php echo $row['Name']; ?></td>
						<td><?php echo $row['Fifty_KG']; ?></td>
						<td><?php echo $row['Fourty_KG']; ?></td>
						<td><?php echo $row['Weight']; ?></td>
						<td><?php echo $row['Price']; ?></td>
					</tr>
					<?php
				}
			}
			else{
				echo "<script>alert('Data Not Entered Successfully');</script>";
			}
			?>
		
	</table>
</body>
</html>