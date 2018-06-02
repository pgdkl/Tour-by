<?php
//start session
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/helpers.php';
//load and initialize user class
require_once __DIR__ . '/user.php';
$user = new User();
if (isset($_POST['signupSubmit'])) {
    $firstName = isset($_POST['first_name']) ? trim($_POST['first_name']) : '';
    $lastName = isset($_POST['last_name']) ? trim($_POST['last_name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $confirmPassword = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

    if ($firstName === '' || $lastName === '' || $email === '' || $password === '' || $confirmPassword === '') {
        $sessData['status']['type'] = 'error';
        $sessData['status']['msg'] = 'Please fill all the fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $sessData['status']['type'] = 'error';
        $sessData['status']['msg'] = 'Please enter a valid email address.';
    } elseif (strlen($password) < 8) {
        $sessData['status']['type'] = 'error';
        $sessData['status']['msg'] = 'Password must be at least 8 characters long.';
    } elseif ($password !== $confirmPassword) {
        $sessData['status']['type'] = 'error';
        $sessData['status']['msg'] = 'Passwords do not match!';
    } else {
        //check whether user exists in the database
        $prevCon['where'] = array('email' => $email);
        $prevCon['return_type'] = 'count';
        $prevUser = $user->getRows($prevCon);
        if ($prevUser > 0) {
            $sessData['status']['type'] = 'error';
            $sessData['status']['msg'] = 'Email already exists!';
        } else {
            //insert user data in the database
            $userData = array(
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'type' => "tourist"
            );
            $insert = $user->insert($userData);
            //set status based on data insert
            if ($insert) {
                $sessData['status']['type'] = 'success';
                $sessData['status']['msg'] = 'You have registered successfully!';
            } else {
                $sessData['status']['type'] = 'error';
                $sessData['status']['msg'] = 'Some problem occurred, please try again.';
            }
        }
    }
    //store signup status into the session
    $_SESSION['sessData'] = $sessData;
    $redirectURL = ($sessData['status']['type'] == 'success') ? 'index.php' : 'signUpTourist.php';
    //redirect to the home/registration page
    redirect($redirectURL);
} elseif (isset($_POST['loginSubmit'])) {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    //check whether login details are empty
    if ($email !== '' && $password !== '') {
        //verify credentials (legacy MD5 hashes are upgraded on success)
        $userData = $user->authenticate($email, $password);
        //set user data and status based on login credentials
        if ($userData) {
            session_regenerate_id(true);
            $sessData['userLoggedIn'] = TRUE;
            $sessData['userID'] = $userData['id'];
            $sessData['status']['type'] = 'success';
            $sessData['status']['msg'] = 'Welcome ' . $userData['first_name'] . '!';
            $_SESSION['uemail'] = $userData['email'];
        } else {
            $sessData['status']['type'] = 'error';
            $sessData['status']['msg'] = 'Wrong email or password, please try again.';
        }
    } else {
        $sessData['status']['type'] = 'error';
        $sessData['status']['msg'] = 'Enter email and password.';
    }
    //store login status into the session
    $_SESSION['sessData'] = $sessData;
    //redirect to the home page
    redirect('index.php');
} elseif (!empty($_REQUEST['logoutSubmit'])) {
    //remove session data and expire the session cookie
    $_SESSION = array();
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
    //start a fresh session so the logout message can be shown on the login page
    session_start();
    session_regenerate_id(true);
    $_SESSION['sessData'] = array(
        'status' => array(
            'type' => 'success',
            'msg' => 'You have been logged out successfully.',
        ),
    );
    //redirect to the home page
    redirect('index.php');
} else {
    //redirect to the home page
    redirect('index.php');
}
