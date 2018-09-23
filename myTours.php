<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/places.php';
require_once __DIR__ . '/includes/db.php';

require_login();
include 'header.php';
require_once __DIR__ . '/config.php';
include 'navbar.php';

$requested = current_user_id();
$tours = db_all(
    $db,
    'SELECT tours.tourDate, tours.acceptedOn, tours.guideId, tours.place, tours.tour_number, tours.review, users.first_name, users.last_name
     FROM tours
     INNER JOIN users ON tours.guideId = users.id
     WHERE tours.touristId = ?
     ORDER BY tours.tourDate DESC',
    array($requested)
);
$loadError = ($tours === false);
if ($loadError) {
    $tours = array();
}
?>
<html>
<title>My tours</title>

<body>
<h1 align="center">My Tours</h1>
<div class="container">
<?php if ($loadError): ?>
    <p class="error">We could not load your tours right now. Please try again later.</p>
<?php elseif (empty($tours)): ?>
    <div class="empty-state">
        <h4>You do not have any tours booked yet.</h4>
        <p>Browse destinations and hire a local guide to get started.</p>
        <a class="btn teal" href="getplaces.php">Find a guide</a>
    </div>
<?php else: ?>
    <table class="bordered">
        <thead>
        <tr>
            <th scope="col">Tour Number</th>
            <th scope="col">Place Name</th>
            <th scope="col">Guide Name</th>
            <th scope="col">Tour Date</th>
            <th scope="col">Tour Confirmed Time</th>
            <th scope="col">Review</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($tours as $row): ?>
            <?php
            $link = 'review.php?' . http_build_query(array(
                'guide' => (int)$row['guideId'],
                'tour' => (int)$row['tour_number'],
            ));
            $guideName = trim($row['first_name'] . ' ' . $row['last_name']);
            ?>
            <tr>
                <td><?php echo e($row['tour_number']); ?></td>
                <td><?php echo e(place_label($row['place'])); ?></td>
                <td><?php echo e($guideName); ?></td>
                <td><?php echo e($row['tourDate']); ?></td>
                <td><?php echo e($row['acceptedOn'] !== null && $row['acceptedOn'] !== '' ? $row['acceptedOn'] : 'Pending confirmation'); ?></td>
                <td>
                    <?php if (!empty($row['review'])): ?>
                        <span class="review-done">Reviewed</span>
                    <?php else: ?>
                        <a href="<?php echo e($link); ?>" class="button button5">Write Review</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
</div>
</body>
</html>
