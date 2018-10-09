<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/helpers.php';

if (!defined('TOURBY_PROFILE_PAGE')) {
    require_login();
    include 'navbar.php';
}

$guideId = isset($_GET['guide']) ? (int)$_GET['guide'] : 0;
if ($guideId <= 0 && !empty($_SESSION['viewValue'])) {
    $guideId = (int)$_SESSION['viewValue'];
}
$tourId = isset($_GET['tour']) ? (int)$_GET['tour'] : 0;
?>
<section class="reviews" aria-labelledby="reviews-heading">
    <div class="container">
        <h5 id="reviews-heading">Reviews</h5>
        <div id="commentSection" data-guide-id="<?php echo e($guideId); ?>" data-tour-id="<?php echo e($tourId); ?>">
        </div>
        <?php if ($tourId > 0): ?>
            <div class="review-form">
                <label for="comment">Write a review</label>
                <textarea id="comment" name="comment" rows="4" maxlength="1000" placeholder="Share your experience with this guide..."></textarea>
                <button class="button button5" type="button" id="submitReview">Post review</button>
            </div>
        <?php endif; ?>
    </div>
</section>
<script src="js/getReviews.js"></script>
