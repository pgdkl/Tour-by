<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/places.php';

require_login();
include 'header.php';
include 'navbar.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';

$place = isset($_GET['id']) ? $_GET['id'] : '';
if (!is_valid_place($place)) {
    $place = '';
}
$_SESSION['uplace'] = $place;
$search = isset($_GET['q']) ? trim($_GET['q']) : '';

$sql = 'SELECT DISTINCT users.id, users.first_name, users.last_name, users.description, users.picURL
        FROM users';
$params = array();
$where = array("users.type = 'guide'");
if ($place !== '') {
    $sql .= ' INNER JOIN servedplaces ON servedplaces.id = users.id';
    $where[] = 'servedplaces.place = ?';
    $params[] = $place;
}
if ($search !== '') {
    $where[] = "(users.first_name LIKE ? OR users.last_name LIKE ? OR CONCAT(users.first_name, ' ', users.last_name) LIKE ?)";
    $like = '%' . $search . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}
$sql .= ' WHERE ' . implode(' AND ', $where) . ' ORDER BY users.first_name, users.last_name';
$guides = db_all($db, $sql, $params);
if ($guides === false) {
    $guides = array();
}
?>
<div class="container">
    <div class="guides-header">
        <h1>Guides for <?php echo e($place !== '' ? place_label($place) : 'All destinations'); ?></h1>
        <p class="guide-count"><?php echo count($guides); ?> guide<?php echo count($guides) === 1 ? '' : 's'; ?> found</p>
        <form class="guide-search" method="get" action="getguide.php">
            <?php if ($place !== ''): ?>
                <input type="hidden" name="id" value="<?php echo e($place); ?>">
            <?php endif; ?>
            <label class="sr-only" for="q">Search guides by name</label>
            <input type="search" id="q" name="q" value="<?php echo e($search); ?>" placeholder="Search by name...">
            <button type="submit" class="btn waves-effect waves-light teal">Search</button>
            <?php if ($search !== ''): ?>
                <a class="btn-flat" href="getguide.php<?php echo $place !== '' ? '?id=' . urlencode($place) : ''; ?>">Clear search</a>
            <?php endif; ?>
        </form>
    </div>
    <?php if (empty($guides)): ?>
        <div class="empty-state">
            <h4>No guides found</h4>
            <p>No guides match your search right now. Try another name or destination.</p>
            <a class="btn teal" href="getplaces.php">Back to destinations</a>
        </div>
    <?php else: ?>
        <div class="row">
            <table class="table bordered guide-table">
                <thead>
                    <tr>
                        <th scope="col">Photo</th>
                        <th scope="col">Guide</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($guides as $guide): ?>
                    <?php
                    $id = (int)$guide['id'];
                    $fullname = $guide['first_name'] . ' ' . $guide['last_name'];
                    $pic = 'img/' . $guide['picURL'];
                    $desc = $guide['description'];
                    $profileLink = 'getprofile.php?' . http_build_query(array('guide' => $id, 'pl' => $place));
                    $hireLink = 'hireguide.php?' . http_build_query(array('guideId' => $id, 'pl' => $place));
                    ?>
                    <tr>
                        <td class="guide-photo" align="center">
                            <img height="100" width="100" src="<?php echo e($pic); ?>" alt="Photo of <?php echo e($fullname); ?>">
                        </td>
                        <td align="center">
                            <h4 class="guidename"><a href="<?php echo e($profileLink); ?>"><?php echo e($fullname); ?></a></h4>
                            <p class="description_guide"><?php echo e($desc); ?></p>
                            <a class="button" href="<?php echo e($hireLink); ?>">Hire me!</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
