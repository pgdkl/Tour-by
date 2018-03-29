<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/helpers.php';

$flash = take_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tour'by Tourist SignUp</title>
    <link rel="stylesheet" href="css/touristSignUp.css" type="text/css" media="all" />
</head>
<body>
  <div class="header">
    <img src="css/img/logowhite.png" alt="Tour'by logo" />
  </div>
<h3 style="color:white;text-align:center">Fill in the form below to meet the best guides in St. John's!</h3>
	<div class="regloginContainer">
		<h2>Enter your information</h2>
		<?php if ($flash): ?>
			<p class="<?php echo e(status_class($flash['type'])); ?>"><?php echo e($flash['msg']); ?></p>
		<?php endif; ?>
		<div class="regisFrm">
			<form action="touristAccount.php" method="post">
				<label class="sr-only" for="first_name">First name</label>
				<input type="text" name="first_name" id="first_name" placeholder="Enter First name..." autocomplete="given-name" required=""><br><br>
				<label class="sr-only" for="last_name">Last name</label>
				<input type="text" name="last_name" id="last_name" placeholder="Enter Last name..." autocomplete="family-name" required=""><br><br>
				<label class="sr-only" for="email">Email address</label>
				<input type="email" name="email" id="email" placeholder="Enter e-mail..." autocomplete="email" required=""><br><br>

				<label class="sr-only" for="password">Password</label>
				<input type="password" name="password" id="password" placeholder="Enter password..." autocomplete="new-password" minlength="8" required=""><br><br>
				<label class="sr-only" for="confirm_password">Confirm password</label>
				<input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm password..." autocomplete="new-password" minlength="8" required=""><br><br>
				<p class="form-hint">Use at least 8 characters for your password.</p>

				<input type="submit" name="signupSubmit" value="Submit">
			</form>
			<p class="form-hint">Already have an account? <a href="index.php">Log in</a></p>
		</div>
	</div>
</body>
</html>
