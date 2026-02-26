<!DOCTYPE html>
<html lang="en">
	
<?php
session_start();
include ('./db_connect.php');
ob_start();
if (!isset ($_SESSION['system'])) {
	$system = $conn->query("SELECT * FROM system_settings limit 1")->fetch_array();
	foreach ($system as $k => $v) {
		$_SESSION['system'][$k] = $v;
	}
}
ob_end_flush();
?>
<link rel="shortcut icon" type="image/jpg" href="images/favicon.jpg">
<head>
	<meta charset="utf-8">
	<meta content="width=device-width, initial-scale=1.0" name="viewport">

	<title>
		<?php echo $_SESSION['system']['name'] ?>
	</title>
	<?php include ('./header.php'); ?>
	<?php
	if (isset ($_SESSION['login_id']))
		header("location:index.php?page=home");
	?>
<link rel="shortcut icon" type="image/jpg" href="images/favicon.jpg">
</head>
<style>
	body {
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
	background-size:cover;
    background-attachment:fixed;
    background-position:right;
    background-repeat:no-repeat;
    background-image: url('./images/bg5.jpg'); 

	 main#main {
		width: 100%;
		height: calc(100%);
	}

	#login-right {
		position: absolute;
		right: ;
		width: 100%;
		height: calc(100%);
		display: flex;
		align-items: center;
	}

	#login-left {
		position: absolute;
		left: 0;
		width: 60%;
		height: calc(100%);
		background: #59b6ec61;
		display: flex;
		align-items: center;
		background: url("./images/bg5.jpg");

		
		background-size: 100% 100%;
	}

	#login-right .card {
		margin: auto;
		z-index: 1
	}

	.logo {
		margin: auto;
		font-size: 8rem;
		padding: .5em 0.7em;
		border-radius: 50% 50%;
		color: #000000b3;
		z-index: 10;
	}

	div#login-right::before {
		content: "";
		position: center;
		top: 0;
		left: 0;
		width: calc(100%);
		height: calc(100%);

	} 
</style>

<body>

	<div id="login-center">
		<div class="w-100" style="margin-center:10%">
			<h4 class="text- text-center"><b>
					<?php echo $_SESSION['system']['name'] ?>
				</b></h4>
			<br>
			<br>
			<div class=" col-md-8">
				<div class="container">
					<form id="login-form">
						<div class="form-group"><br>
						<center><h2 class="text-white">Login</h2><br></center>
						<hr>
							<label for="username" class="control-label" > <h7 class="text-light">Username</label> 
							<input type="text" id="username" name="username" class="form-control">
			
							<label for="password" class="control-label"><h7 class="text-light">Password</label>
							<input type="password" id="password" name="password" class="form-control">
							
						<br><br>
						</div>
						<center><button class="btn-sm btn-block btn-wave  btn-primary">Login</button></center>
					</form>
				
				</div>
			</div>
		</div>
	</div>



	<a href="#" class="back-to-top"><i class="icofont-simple-up"></i></a>


</body>
<script>

	$('#login-form').submit(function (e) {
		e.preventDefault()
		$('#login-form button[type="button"]').attr('disabled', true).html('Logging in...');
		if ($(this).find('.alert-danger').length > 0)
			$(this).find('.alert-danger').remove();
		$.ajax({
			url: 'ajax.php?action=login',
			method: 'POST',
			data: $(this).serialize(),
			error: err => {
				console.log(err)
				$('#login-form button[type="button"]').removeAttr('disabled').html('Login');

			},
			success: function (resp) {
				if (resp == 1) {
					location.href = 'index.php?page=home';
				} else {
					$('#login-form').prepend('<div class="alert alert-danger">Username or password is incorrect.</div>')
					$('#login-form button[type="button"]').removeAttr('disabled').html('Login');
				}
			}
		})
	})
</script>

</html>




