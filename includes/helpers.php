<?php
/**
 * Presentation and session helpers shared by the application pages.
 */
function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirect($url)
{
    header('Location: ' . $url);
    exit;
}

function is_logged_in()
{
    return !empty($_SESSION['sessData']['userLoggedIn']) && !empty($_SESSION['sessData']['userID']);
}

function current_user_id()
{
    return is_logged_in() ? (int)$_SESSION['sessData']['userID'] : null;
}

function require_login()
{
    if (!is_logged_in()) {
        redirect('index.php');
    }
}

/**
 * Return and clear the one-time status message stored in the session.
 */
function take_flash()
{
    if (empty($_SESSION['sessData']['status']['msg'])) {
        return null;
    }
    $flash = $_SESSION['sessData']['status'];
    unset($_SESSION['sessData']['status']);
    return $flash;
}

function status_class($type)
{
    return $type === 'success' ? 'success' : 'error';
}
