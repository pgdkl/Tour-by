<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/helpers.php';

if (is_logged_in()) {
    redirect('getplaces.php');
}
$flash = take_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tour'by | Login</title>
  <link rel="stylesheet" href="css/login.css" type="text/css" media="all" />
</head>
<body>
  <div class="header">
    <img src="css/img/logowhite.png" alt="Tour'by logo" />
  </div>
  <div class="loginContainer">
    <h2>Login</h2>
    <?php if ($flash): ?>
      <p class="<?php echo e(status_class($flash['type'])); ?>"><?php echo e($flash['msg']); ?></p>
    <?php endif; ?>
    <div class="regisFrm">
      <form action="touristAccount.php" method="post">
        <label class="sr-only" for="email">Email address</label>
        <input type="email" name="email" id="email" placeholder="Enter e-mail..." autocomplete="email" required=""><br><br>
        <label class="sr-only" for="password">Password</label>
        <input type="password" name="password" id="password" placeholder="Enter password..." autocomplete="current-password" required=""><br><br>

        <input type="submit" name="loginSubmit" value="Login">
      </form>
      <p>New to Tour'by?</p>
      <input type="button" value="Sign up as tourist" onclick="location.href='signUpTourist.php';">
      <input type="button" value="Sign up as guide" onclick="location.href='signUpGuide.php';">
    </div>
  </div>
  <footer id="footer">
    <p>Developed by Prasanga, Anuj and Ray</p>
  </footer>
</body>
</html>
