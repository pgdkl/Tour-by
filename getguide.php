<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/places.php';

require_login();
include 'header.php';
include 'navbar.php';
require_once __DIR__ . '/config.php';

$place = isset($_GET['id']) ? $_GET['id'] : '';
if (!is_valid_place($place)) {
    $place = '';
}
$_SESSION['uplace'] = $place;
$sql = "SELECT id   FROM servedplaces  ";

//find out which place the tourist is searching
if ($place === 'geo') {
    $sql = "SELECT id   FROM servedplaces where place='geo' ";
} else if ($place === 'signalhill') {
    $sql = "SELECT id   FROM servedplaces where place='signalhill' ";
} else if ($place === 'capespear') {
    $sql = "SELECT id   FROM servedplaces where place='capspear' ";
}
//fetch guides and their details in a single query
require_once __DIR__ . '/includes/db.php';
$sql = 'SELECT DISTINCT users.id, users.first_name, users.last_name, users.description, users.picURL
        FROM users';
$params = array();
$where = array("users.type = 'guide'");
if ($place !== '') {
    $sql .= ' INNER JOIN servedplaces ON servedplaces.id = users.id';
    $where[] = 'servedplaces.place = ?';
    $params[] = $place;
}
$sql .= ' WHERE ' . implode(' AND ', $where) . ' ORDER BY users.first_name, users.last_name';
$guides = db_all($db, $sql, $params);
if ($guides === false) {
    $guides = array();
}
echo '<div class="container">
<div class="row">
 <table class="table bordered"  border=1>';
//go through all the results and display them in the html
foreach ($guides as $guide) {
    $id = (int)$guide['id'];
    $fullname = $guide['first_name'] . ' ' . $guide['last_name'];
    $pic = 'img/' . $guide['picURL'];
    $desc = $guide['description'];
    $profileLink = 'getprofile.php?' . http_build_query(array('guide' => $id, 'pl' => $place));
    $hireLink = 'hireguide.php?' . http_build_query(array('guideId' => $id, 'pl' => $place));
    echo(
        '
      <tr>
          <td align="center">
              <img height="100px" width="100px" src="' . e($pic) . '">
          </td>
          <td align="center">
              <p class="guidename"><h4><a href="' . e($profileLink) . '">' . e($fullname) . '</a></h4></p>
              <p class="description_guide">' . e($desc) . '</p>
              <a class="button" href="' . e($hireLink) . '">HIRE ME!</a>

          </td>
      </tr>
      '
    );
}
echo'</table>
      </div>
      </div>';
?>
