<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/places.php';
require_once __DIR__ . '/includes/db.php';

require_login();
include 'header.php';
include 'navbar.php';
require_once __DIR__ . '/config.php';

$s = $_SESSION['sessData'];
$place = isset($_SESSION['uplace']) ? $_SESSION['uplace'] : '';
$requestedPlace = isset($_GET['pl']) ? $_GET['pl'] : null;
if (!is_valid_place($place) || $requestedPlace !== $place) {
    echo '<div class="container"><p class="error">Your session has expired. Please choose a destination again.</p><a class="btn teal" href="getplaces.php">Back to destinations</a></div>';
    return;
}
$id = isset($_GET['guideId']) ? (int)$_GET['guideId'] : 0;
$guide = db_one($db, 'SELECT email, first_name, last_name FROM users WHERE id = ? AND type = ?', array($id, 'guide'));
if (!$guide) {
    http_response_code(404);
    echo '<div class="container"><h1>Guide not found</h1><p>The guide you are looking for does not exist.</p><a class="btn teal" href="getplaces.php">Back to destinations</a></div>';
    return;
}
$email = $guide['email'];
$guideName = trim($guide['first_name'] . ' ' . $guide['last_name']);
$minDate = gmdate('Y-m-d', strtotime('+1 day'));
$proposedDate = '';
$message = '';
$errors = array();
$sent = false;
if (isset($_POST['submit'])) {
    $dateProp = $_POST['propdate'];
    date_default_timezone_set('UTC');
    $date = date('m/d/Y', time());

    if (strtotime($dateProp) <= strtotime($date)) {
        echo "<p align='center' style='font-size:200%;color:red;'>Set a valid date</p>";
    } else {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
        $basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
        $confirmationLink = $scheme . '://' . $host . $basePath . '/confirmation.php?' . http_build_query(array(
            'pl' => $place,
            't' => $s['userID'],
            'g' => $id,
            'bD' => $dateProp,
        ));
        $to = $email;
        $subject = "You have been booked.";
        $txt = "Hi,
    You have been booked for a tour guide. Please view the following message from the tourist who booked you:
    " . $_POST['message'] . "
         To confirm this tour, please follow the following link.
         " . $confirmationLink;;
        $headers = "From:" . $_SESSION['uemail'];;
        mail($to, $subject, $txt, $headers);
        echo "<h1 align='center'> Your response has been successfully sent</h1>";
        return;
    }

}
?>
<div class="container">
    <h1>Contact the guide</h1>
    <?php if ($sent): ?>
        <p class="success">Your tour request has been sent to <?php echo e($guideName); ?>.</p>
        <a class="btn teal" href="getplaces.php">Back to destinations</a>
    <?php else: ?>
        <?php if (!empty($errors)): ?>
            <div class="error">
                <?php foreach ($errors as $error): ?>
                    <p><?php echo e($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <p><strong>To:</strong> <?php echo e($guideName); ?> (<?php echo e($email); ?>)</p>
        <p><strong>Destination:</strong> <?php echo e(place_label($place)); ?></p>
        <form method="post" action="">
            <label for="propdate">Propose a date</label>
            <input type="date" id="propdate" name="propdate" min="<?php echo e($minDate); ?>" value="<?php echo e($proposedDate); ?>" required>
            <label for="message">Your message</label>
            <textarea class="materialize-textarea" id="message" name="message" rows="8" cols="50" maxlength="2000" required><?php echo e($message); ?></textarea>
            <button class="btn" type="submit" name="submit" value="1">Send request</button>
        </form>
    <?php endif; ?>
</div>
