<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');

function review_respond($status, array $payload)
{
    http_response_code($status);
    echo json_encode($payload);
    exit;
}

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

if (!is_logged_in()) {
    review_respond(401, array('error' => 'Please log in to continue.'));
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    review_respond(405, array('error' => 'POST requests only.'));
}

$guideId = isset($_POST['command']) ? (int)$_POST['command'] : 0;
if ($guideId <= 0) {
    review_respond(400, array('error' => 'A valid guide id is required.'));
}

if (isset($_POST['comment']) || isset($_POST['tournum'])) {
    $tourNo = isset($_POST['tournum']) ? (int)$_POST['tournum'] : 0;
    $comment = isset($_POST['comment']) ? trim($_POST['comment']) : '';
    if ($tourNo <= 0) {
        review_respond(400, array('error' => 'A valid tour is required.'));
    }
    if ($comment === '') {
        review_respond(400, array('error' => 'Please write a review before posting.'));
    }
    if (strlen($comment) > 1000) {
        review_respond(400, array('error' => 'Your review must be 1000 characters or fewer.'));
    }
    $saved = db_exec(
        $db,
        'UPDATE tours SET review = ? WHERE tour_number = ? AND touristId = ?',
        array($comment, $tourNo, current_user_id())
    );
    if (!$saved) {
        review_respond(500, array('error' => 'Your review could not be saved. Please try again.'));
    }
}

$rows = review_fetch_rows($db, $guideId);
if ($rows === false) {
    review_respond(500, array('error' => 'Reviews could not be loaded right now.'));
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

review_respond(200, array('reviews' => $reviews));
