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

$sqlguide = "select first_name, last_name, email from users where (id=" . $guideID . ")";
$sqltourist = "select first_name, last_name, email from users where (id=" . $touristID . ")";
$tguide = $db->query($sqlguide);
$ttourist = $db->query($sqltourist);
if (!$tguide || !$ttourist) {
    die(' There was an error with query' . $db->error);
}
$guide = $tguide->fetch_assoc();
$tourist = $ttourist->fetch_assoc();
if (!$guide || !$tourist) {
    http_response_code(404);
    echo '<div class="container"><h1>Booking not found</h1><p>We could not find the guide or tourist for this request.</p><a class="btn teal" href="getplaces.php">Back to destinations</a></div>';
    exit;
}
$email = $tourist['email'];
$gemail = $guide['email'];
date_default_timezone_set('UTC');

if (isset($_POST['submit'])) {
if($_POST['offer']=='accept'){
    $date_field         = date('Y-m-d',strtotime($_GET['bD']));
    $qu = "insert into tours (touristId,guideId,tourDate,place) values(".$touristID.",".$guideID.","."'".$date_field."'".","."'".$_GET['pl']."' )" ;
    $res = $db->query($qu);
    if (!$res) {

        die(' There was an error with query' . $db->error);

    }
}
    $to = $email;
    $subject = "Tourby: Response from your guide";
    $txt = "Hi,
Your potential tour guide has sent you a message.Please view the following message from the tourist who booked you:
" . $_POST['message'];
    $headers = "From: ".$gemail;

    mail($to, $subject, $txt, $headers);
echo"<h1> Your response has been successfully sent</h1>";
return;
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
