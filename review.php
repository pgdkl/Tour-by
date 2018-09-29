<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/helpers.php';

if (!defined('TOURBY_PROFILE_PAGE')) {
    require_login();
    include 'navbar.php';
}

$value = isset($_GET['guide']) ? (int)$_GET['guide'] : 0;
if ($value <= 0 && !empty($_SESSION['viewValue'])) {
    $value = (int)$_SESSION['viewValue'];
}
$tourno = isset($_GET['tour']) ? (int)$_GET['tour'] : 0;
?>
<html>
<head>
    <?php //include 'header.php';?>

    <script src="js/getReviews.js">
    </script>

</head>
<body>
<div class="container">
    <h5>Reviews</h5>

    <div id="commentSection" data-guide-id="<?php echo $value; ?>">
    </div>
<?php if(isset($_GET['tour'])){
echo'
    <div class="styled-input wide">
          <textarea id="comment"></textarea>

          <label>Write a review</label>

          <span></span></div>
    <button class="button button5" onclick="loadAll(3,'. $tourno.' ); return false;">POST</button>';}?>
</div>
<script>
    loadAll(0, 0);

</script>
</body>
</html>
