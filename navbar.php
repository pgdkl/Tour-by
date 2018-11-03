<?php
include_once 'header.php'; ?>

<nav class="teal darken-3" aria-label="Main navigation">
    <div class="nav-wrapper container">
        <a id="logo-container" href="getplaces.php" class="brand-logo">
            <img class="responsive-img" style="padding-top: 5px;" height="100" width="100" src="img/logowhite.png" alt="Tour'by home">
        </a>
        <ul class="right hide-on-med-and-down">
            <li><a href="getplaces.php">Destinations</a></li>
            <li><a href="myTours.php">My Tours</a></li>
            <li><a href="touristAccount.php?logoutSubmit=1" class="logout">Logout</a></li>
        </ul>

        <ul id="nav-mobile" class="side-nav" aria-label="Mobile navigation">
            <li><a href="getplaces.php">Destinations</a></li>
            <li><a href="myTours.php">My Tours</a></li>
            <li><a href="touristAccount.php?logoutSubmit=1" class="logout">Logout</a></li>
        </ul>
        <a href="#" data-activates="nav-mobile" class="button-collapse" aria-label="Open navigation menu">
            <i class="material-icons" aria-hidden="true">menu</i>
        </a>
    </div>
</nav>
<script>
    $(document).ready(function () {
        $('.button-collapse').sideNav();
    });
</script>
