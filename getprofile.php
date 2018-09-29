<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/places.php';
require_once __DIR__ . '/includes/db.php';

require_login();
include_once 'navbar.php';
require_once __DIR__ . '/config.php';

$id = isset($_GET['guide']) ? (int)$_GET['guide'] : 0;
$place = isset($_GET['pl']) ? $_GET['pl'] : '';
if (!is_valid_place($place)) {
    $place = '';
}
$_SESSION['viewValue'] = $id;

$data = db_one(
    $db,
    'SELECT first_name, owns_car, last_name, rate, description, languages, picURL FROM users WHERE id = ? AND type = ?',
    array($id, 'guide')
);
if (!$data) {
    http_response_code(404);
    echo '<div class="container"><h1>Guide not found</h1><p>The guide you are looking for does not exist.</p><a class="btn teal" href="getplaces.php">Back to destinations</a></div>';
    exit;
}
$pic = !empty($data['picURL']) ? 'img/' . $data['picURL'] : 'img/logo.png';
$desc = $data['description'];
$lang = $data['languages'];
$rate = $data['rate'];
$own = $data['owns_car'];
$fullname = $data['first_name'] . " " . $data['last_name'];
$hirename = 'hireguide.php?' . http_build_query(array('guideId' => $id, 'pl' => $place));

$placeLabels = array();
$servedRows = db_all($db, 'SELECT place FROM servedplaces WHERE id = ? ORDER BY place', array($id));
if ($servedRows) {
    foreach ($servedRows as $row) {
        $placeLabels[] = place_label($row['place']);
    }
}
$ownLabel = ($own === 'true') ? 'Yes' : (($own === 'false') ? 'No' : 'Not specified');
$rateLabel = ($rate !== null && $rate !== '') ? '$' . number_format((float)$rate, 2) . ' per trip' : 'Not specified';
?>

<title>Profile</title>

<div class="container center">
    <div class="row teal lighten-2 z-depth-2">
    <figure class="card-profile-image">
        <img src="<?php echo e($pic); ?>" alt="Profile photo of <?php echo e($fullname); ?>" class="circle z-depth-2 responsive-img activator">
    </figure>
        <h4 class="white-text" align="center"><?php echo e($fullname); ?></h4>
    </div>
<a href="<?php echo e($hirename); ?>" class="btn profile-hire-btn">HIRE ME</a>
<div id="profile-page-content" class="row">

    <div id="profile-page-sidebar" class="col s12 m12">
        <div class="card light-blue">
            <div class="card-content white-text">
                <span class="card-title">About Me!</span>
                <p><?php echo e($desc); ?></p></div>
        </div>

        <ul id="profile-page-about-details" class="collection z-depth-1">
            <li class="collection-item">
                <div class="row">
                    <div class="col s5 grey-text darken-1"><i class="material-icons">place</i>Places served</div>
                    <div class="col s7 grey-text text-darken-4 right-align"><?php echo e(empty($placeLabels) ? 'Not specified' : implode(', ', $placeLabels)); ?></div>
                </div>
            </li>

            <li class="collection-item">
                <div class="row">
                    <div class="col s5 grey-text darken-1"><i class= "material-icons ">language</i>Language</div>
                    <div class="col s7 grey-text text-darken-4 right-align"><?php echo e($lang); ?></div>
                </div>
            </li>

            <li class="collection-item">
                <div class="row">
                    <div class="col s5 grey-text darken-1"><i class="material-icons">directions_car</i> Own vehicle</div>
                    <div class="col s7 grey-text text-darken-4 right-align"><?php echo e($ownLabel); ?></div>
                </div>
            </li>

            <li class="collection-item">
                <div class="row">
                    <div class="col s5 grey-text darken-1"><i class="material-icons">monetization_on</i> Rate</div>
                    <div class="col s7 grey-text text-darken-4 right-align"><?php echo e($rateLabel); ?></div>
                </div>
            </li>
        </ul>

    </div>

    <?php
define('TOURBY_PROFILE_PAGE', true);
include 'review.php';
?>