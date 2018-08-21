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
    $proposedDate = isset($_POST['propdate']) ? trim($_POST['propdate']) : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';

    $parsedDate = DateTime::createFromFormat('Y-m-d', $proposedDate);
    if (!$parsedDate || $parsedDate->format('Y-m-d') !== $proposedDate) {
        $errors[] = 'Please choose a valid date.';
    } elseif ($proposedDate < $minDate) {
        $errors[] = 'Please choose a date after today.';
    }
    if ($message === '') {
        $errors[] = 'Please include a short message for your guide.';
    } elseif (strlen($message) > 2000) {
        $errors[] = 'Your message must be 2000 characters or fewer.';
    }

    if (empty($errors)) {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
        $basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
        $confirmationLink = $scheme . '://' . $host . $basePath . '/confirmation.php?' . http_build_query(array(
            'pl' => $place,
            't' => $s['userID'],
            'g' => $id,
            'bD' => $proposedDate,
        ));
        $to = $email;
        $subject = "Tour'by: New tour request";
        $txt = "Hi " . $guideName . ",\n\n"
            . "A tourist would like to book you for a tour.\n\n"
            . "Message:\n" . $message . "\n\n"
            . "Proposed date: " . $proposedDate . "\n"
            . "Destination: " . place_label($place) . "\n\n"
            . "To accept or decline this request, open the following link:\n"
            . $confirmationLink . "\n";
        $fromEmail = !empty($_SESSION['uemail']) ? $_SESSION['uemail'] : 'no-reply@' . $host;
        $headers = "From: Tour'by <" . $fromEmail . ">\r\n"
            . "Reply-To: " . $fromEmail . "\r\n"
            . "Content-Type: text/plain; charset=UTF-8\r\n";
        if (@mail($to, $subject, $txt, $headers)) {
            $sent = true;
        } else {
            $errors[] = 'Sorry, the request could not be sent right now. Please try again later.';
        }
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
