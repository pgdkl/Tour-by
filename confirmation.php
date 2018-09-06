<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/places.php';
require_once __DIR__ . '/includes/db.php';

include 'header.php';
require_once __DIR__ . '/config.php';

$guideID = isset($_GET['g']) ? (int)$_GET['g'] : 0;
$touristID = isset($_GET['t']) ? (int)$_GET['t'] : 0;
$bookDate = isset($_GET['bD']) ? trim($_GET['bD']) : '';
$place = isset($_GET['pl']) ? $_GET['pl'] : '';

$parsedDate = DateTime::createFromFormat('Y-m-d', $bookDate);
if ($guideID <= 0 || $touristID <= 0 || $guideID === $touristID || !$parsedDate || $parsedDate->format('Y-m-d') !== $bookDate || !is_valid_place($place)) {
    http_response_code(400);
    echo '<div class="container"><h1>Invalid request</h1><p>The booking link is incomplete or invalid.</p><a class="btn teal" href="getplaces.php">Back to destinations</a></div>';
    exit;
}

$guide = db_one($db, 'SELECT first_name, last_name, email FROM users WHERE id = ? AND type = ?', array($guideID, 'guide'));
$tourist = db_one($db, 'SELECT first_name, last_name, email FROM users WHERE id = ? AND type = ?', array($touristID, 'tourist'));
if (!$guide || !$tourist) {
    http_response_code(404);
    echo '<div class="container"><h1>Booking not found</h1><p>We could not find the guide or tourist for this request.</p><a class="btn teal" href="getplaces.php">Back to destinations</a></div>';
    exit;
}
$guideName = trim($guide['first_name'] . ' ' . $guide['last_name']);
$touristName = trim($tourist['first_name'] . ' ' . $tourist['last_name']);
$email = $tourist['email'];
$gemail = $guide['email'];
date_default_timezone_set('UTC');

$responseMessage = '';
$responseSent = false;
$responseErrors = array();

if (isset($_POST['submit'])) {
    $offer = isset($_POST['offer']) ? $_POST['offer'] : '';
    $responseMessage = isset($_POST['message']) ? trim($_POST['message']) : '';

    if ($offer !== 'accept' && $offer !== 'reject') {
        $responseErrors[] = 'Please choose whether to accept or reject the offer.';
    }
    if ($responseMessage === '') {
        $responseErrors[] = 'Please include a message for the tourist.';
    } elseif (strlen($responseMessage) > 2000) {
        $responseErrors[] = 'Your message must be 2000 characters or fewer.';
    }

    if (empty($responseErrors)) {
        $bookingSaved = true;
        if ($offer === 'accept') {
            $bookingSaved = db_exec(
                $db,
                'INSERT INTO tours (touristId, guideId, tourDate, place, acceptedOn) VALUES (?, ?, ?, ?, NOW())',
                array($touristID, $guideID, $bookDate, $place)
            );
        }
        if (!$bookingSaved) {
            $responseErrors[] = 'There was a problem saving the tour. Please try again.';
        } else {
            $to = $email;
            $subject = "Tour'by: Response from your guide";
            $txt = "Hi " . $touristName . ",\n\n"
                . $guideName . " has responded to your tour request for " . place_label($place) . " on " . $bookDate . ".\n\n"
                . "Message:\n" . $responseMessage . "\n\n"
                . ($offer === 'accept' ? "The tour has been accepted and added to your tours.\n" : "The request was declined.\n");
            $headers = "From: Tour'by <" . $gemail . ">\r\n"
                . "Reply-To: " . $gemail . "\r\n"
                . "Content-Type: text/plain; charset=UTF-8\r\n";
            if (@mail($to, $subject, $txt, $headers)) {
                $responseSent = true;
            } else {
                $responseErrors[] = 'The response was saved, but the email notification could not be sent.';
            }
        }
    }
}

?>
<div class="container">
    <h1>Tour confirmation</h1>
    <?php if ($responseSent): ?>
        <p class="success">Your response has been successfully sent.</p>
        <a class="btn teal" href="getplaces.php">Back to destinations</a>
    <?php else: ?>
        <?php if (!empty($responseErrors)): ?>
            <div class="error">
                <?php foreach ($responseErrors as $error): ?>
                    <p><?php echo e($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <p><strong>Tourist:</strong> <?php echo e($touristName); ?> (<?php echo e($email); ?>)</p>
        <p><strong>Proposed date:</strong> <?php echo e($bookDate); ?></p>
        <p><strong>Destination:</strong> <?php echo e(place_label($place)); ?></p>
        <form method="post" action="">
            <label for="message">Your response</label>
            <textarea class="materialize-textarea" id="message" name="message" rows="8" cols="50" maxlength="2000" required><?php echo e($responseMessage); ?></textarea>
            <p>
                <label><input name="offer" type="radio" id="ac" value="accept" required> Accept offer</label>
                <label><input name="offer" type="radio" id="rj" value="reject"> Reject offer</label>
            </p>
            <button class="btn" type="submit" name="submit" value="1">Send response</button>
        </form>
    <?php endif; ?>
</div>
