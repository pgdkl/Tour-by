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
            $subject = "Tourby: Response from your guide";
            $txt = "Hi,\nYour potential tour guide has sent you a message. Please view the following message from the tourist who booked you:\n" . $responseMessage;
            $headers = "From: " . $gemail;
            mail($to, $subject, $txt, $headers);
            $responseSent = true;
        }
    }
}

echo '

<html>
<head>
    <title> Confirmation</title>
</head>
<body>
<h1 align="center">Tour Confirmation </h1>
<div class="container">
 <div class="row">
 Tourist\'s name: ' . $tourist['first_name']." ".$tourist['last_name'] . '
 
 <br/>Proposed Date: '.$_GET['bD'].'
 
<form method="post" action="">
    <p name="email">Tourist\'s email: ' . $email . '</p>
    <label for="message">Your response:</label><br/>
    <textarea class="materialize-textarea"  name="message"></textarea> <br/><br/><br/>
    <input name="offer" type="radio" id="ac" value="accept"/>
      <label for="ac">Accept Offer</label>
<input name="offer" type="radio" id="rj" value="reject"/>
      <label for="rj">Reject Offer</label>
    <br/>
    
    <input class="btn"type="submit" name="submit" value="Send">
</form>
</div>
</div>
</body>
</html>'
?>
