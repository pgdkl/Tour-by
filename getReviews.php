<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/config.php';

function review_fetch_rows(mysqli $db, $guideId)
{
    return db_all(
        $db,
        'SELECT tours.tourDate, tours.tour_number, tours.review, users.first_name, users.last_name
         FROM tours
         INNER JOIN users ON tours.touristId = users.id
         WHERE tours.guideId = ? AND tours.review IS NOT NULL AND tours.review <> ""
         ORDER BY tours.tour_number DESC
         LIMIT 30',
        array($guideId)
    );
}

header('Content-Type: application/json; charset=utf-8');

if (!is_logged_in()) {
    http_response_code(401);
    echo json_encode('Please log in to continue.');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode('POST requests only.');
    exit;
}

$guideId = isset($_POST['command']) ? (int)$_POST['command'] : 0;
if ($guideId <= 0) {
    http_response_code(400);
    echo json_encode('A valid guide id is required.');
    exit;
}

if (isset($_POST['comment']) || isset($_POST['tournum'])) {
    $tourNo = isset($_POST['tournum']) ? (int)$_POST['tournum'] : 0;
    $comment = isset($_POST['comment']) ? trim($_POST['comment']) : '';
    if ($tourNo <= 0) {
        http_response_code(400);
        echo json_encode('A valid tour is required.');
        exit;
    }
    if ($comment === '') {
        http_response_code(400);
        echo json_encode('Please write a review before posting.');
        exit;
    }
    if (strlen($comment) > 1000) {
        http_response_code(400);
        echo json_encode('Your review must be 1000 characters or fewer.');
        exit;
    }
    $saved = db_exec(
        $db,
        'UPDATE tours SET review = ? WHERE tour_number = ? AND touristId = ?',
        array($comment, $tourNo, current_user_id())
    );
    if (!$saved) {
        http_response_code(500);
        echo json_encode('Your review could not be saved. Please try again.');
        exit;
    }
}

$rows = review_fetch_rows($db, $guideId);
if ($rows === false) {
    http_response_code(500);
    echo json_encode('Reviews could not be loaded right now.');
    exit;
}

$reviews = array();
foreach ($rows as $row) {
    $reviews[] = array(
        'comment' => $row['review'],
        'author' => trim($row['first_name'] . ' ' . $row['last_name']),
        'tourId' => $row['tour_number'],
        'tourDate' => $row['tourDate'],
    );
}

if (empty($reviews)) {
    echo json_encode('No reviews yet!');
} else {
    echo json_encode($reviews);
}
