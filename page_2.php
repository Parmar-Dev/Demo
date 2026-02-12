<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
	<style type="text/css">
		*{
			box-sizing: border-box;
			font-size: 20px;
			font-family: verdana;
		}
		body{
			
		}
		.col1{
			border: 2px solid black;
			border-radius: 20px;
			padding: 40px;
			display: inline-block;
			margin-left: 600px;
			margin-top: 20px;
		}
		.col2{
			border: 2px solid black;
			border-radius: 20px;
			padding: 20px;
			line-height: 50px;
			width: 350px;
			display: inline-block;

		}
	</style>
</head>
<body>
	<div style="margin-left:600px;margin-top: 20px;"><a href="page_3.php"><button>Show Data</button></a></div>
	<form class="col1" method="post">
		<label>Name</label>
		<label style="margin-left:17px"><input type="text" name="name" placeholder="Enter a Name"></label><br><br>
		<label>50 kg x</label>
		<label><input type="number" placeholder="Number of Bags" name="n1"></label><br><br>
		<label>40 kg x</label>
		<label><input type="number" placeholder="Number of Bags" name="n2"></label><br><br>
		<button name="submit" style="margin-left:120px">Submit</button>
	</form><br><br>
	<div style="padding-left: 650px;">
		<?php
			if(isset($_POST['submit'])){
				$name=$_POST['name'];
				$_50=$_POST['n1'];
				$_40=$_POST['n2'];
				$total_w=($_50*50)+($_40*40);
				$total_m=$total_w*32;
			?>
				<form class="col2">
					<label><?php echo "Total Weight :".$total_w." Kg"; ?></label>
					<label><?php echo "<br>Total Money :".$total_m; ?></label><br>
					<label>Deposit<input type="number" name="deposit"></label><br>
					
				</form>
			<?php
				$deposit=$_POST['deposit'];
				$remaining=$total_m-$deposit;
				?>
					<label><?php echo "Remaing :".$remaining; ?></label>
				<?php
				$conn=mysqli_connect('localhost','root','','farm');
				if($conn){
					$qry="INSERT INTO data(Name,Fifty_KG,Fourty_KG,Weight,Price) values('$name','$_50','$_40','$total_w','$total_m')";
					$result=mysqli_query($conn,$qry);
					if($result){
						echo "<script>alert('Data Entered Successfully');</script>";
					}
					else{
						echo "<script>alert('Data Not Entered Successfully');</script>";
					}
				}
				else{
					echo "<script>alert('Connection is not Established');</script>";
				}
			}
		?>		
	</div>
</body>
</html>

