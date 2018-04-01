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
    <title>Tour'by Guide SignUp</title>
    <link rel="stylesheet" href="css/guideSignUp.css" type="text/css" media="all" />
</head>
<body>

<div class="header">
    <img src="css/img/logowhite.png" alt="Tour'by logo" />
</div>

<h3 style="color:white;text-align:center">Fill in the form below to meet tourists looking for guides like you!</h3>
<div class="regloginContainer">
    <h2>Enter your information</h2>
    <?php if ($flash): ?>
        <p class="<?php echo e(status_class($flash['type'])); ?>"><?php echo e($flash['msg']); ?></p>
    <?php endif; ?>
    <div class="regisFrm">
        <form action="guideAccount.php" method="post" enctype="multipart/form-data">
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

            <label class="sr-only" for="description">About you</label>
            <input type="text" name="description" id="description" placeholder="Tell us something about yourself..." required=""><br><br>

            <label for="rate">Your rate (CAD per tour)</label>
            <input type="number" name="rate" id="rate" min="0" step="0.01" required=""><br><br>

            <fieldset class="choice-group">
                <legend>Do you own a car?</legend>
                <label><input type="radio" name="car" value="true" required> Yes</label>
                <label><input type="radio" name="car" value="false"> No</label>
            </fieldset>

            <fieldset class="choice-group">
                <legend>Select the places that you are able to serve:</legend>
                <label><input type="checkbox" name="sp[]" value="signalhill"> Signal Hill</label>
                <label><input type="checkbox" name="sp[]" value="capspear"> Cape Spear</label>
                <label><input type="checkbox" name="sp[]" value="geo"> Johnson Geo Centre</label>
            </fieldset>

            <label for="languages">Languages you speak</label>
            <textarea name="languages" id="languages" rows="1" cols="15"></textarea><br><br>

            <label for="photo">Upload your profile picture (JPG or PNG, max 5 MB)</label>
            <input type="file" name="photo" id="photo" accept=".jpg,.jpeg,.png,image/jpeg,image/png" required=""><br><br>

            <input type="submit" name="signupSubmit" value="Submit">
        </form>
        <p class="form-hint">Already have an account? <a href="index.php">Log in</a></p>
    </div>
</div>
</body>
</html>
