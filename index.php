<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/helpers.php';

if (is_logged_in()) {
    redirect('getplaces.php');
}
$flash = take_flash();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Tour'by </title>
  <link rel="stylesheet" href="css/login.css" type="text/css" media="all" />

</head>
<body>
  <div class="header">
    <img src = "css/img/logowhite.png" />

  </div>
  <div class="loginContainer">
    <h2>Login</h2>
    <?php if ($flash): ?>
      <p class="<?php echo e(status_class($flash['type'])); ?>"><?php echo e($flash['msg']); ?></p>
    <?php endif; ?>
    <div class="regisFrm">
      <form action="touristAccount.php" method="post">
        <input type="email" name="email" placeholder="Enter e-mail..." required=""><br><br>
        <input type="password" name="password" placeholder="Enter password..." required=""><br><br>

        <input type="submit" name="loginSubmit" value="Login">
        <p>New to Tour'by?</p>
        <input type="button" value="Sign up as tourist" onclick="location.href='signUpTourist.php';">
        <input type="button" value="Sign up as guide" onclick="location.href='signUpGuide.php';">
      </form>
    </div>
  </div>
  <footer id="footer">
    <p>Developed by Prasanga, Anuj and Ray</p>
  </footer>
</body>
</html>
