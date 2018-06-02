<?php
//start session
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/places.php';
require_once __DIR__ . '/includes/db.php';
//load and initialize user class
require_once __DIR__ . '/user.php';
$user = new User();
if (isset($_POST['signupSubmit'])) {
    $firstName = isset($_POST['first_name']) ? trim($_POST['first_name']) : '';
    $lastName = isset($_POST['last_name']) ? trim($_POST['last_name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $confirmPassword = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $languages = isset($_POST['languages']) ? trim($_POST['languages']) : '';
    $rate = isset($_POST['rate']) ? trim($_POST['rate']) : '';
    $ownsCar = isset($_POST['car']) ? $_POST['car'] : '';
    $selectedPlaces = isset($_POST['sp']) && is_array($_POST['sp']) ? $_POST['sp'] : array();
    $validPlaces = array();
    foreach ($selectedPlaces as $place) {
        if (is_valid_place($place)) {
            $validPlaces[] = $place;
        }
    }

    if ($firstName === '' || $lastName === '' || $email === '' || $password === '' || $confirmPassword === '' || $description === '') {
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
    } elseif ($rate === '' || !is_numeric($rate) || (float)$rate < 0) {
        $sessData['status']['type'] = 'error';
        $sessData['status']['msg'] = 'Please enter a valid rate (0 or greater).';
    } elseif ($ownsCar !== 'true' && $ownsCar !== 'false') {
        $sessData['status']['type'] = 'error';
        $sessData['status']['msg'] = 'Please tell us whether you own a car.';
    } elseif (empty($validPlaces)) {
        $sessData['status']['type'] = 'error';
        $sessData['status']['msg'] = 'Please select at least one place you can serve.';
    } else {
        //check whether user exists in the database
        $prevCon['where'] = array('email' => $email);
        $prevCon['return_type'] = 'count';
        $prevUser = $user->getRows($prevCon);
        if ($prevUser > 0) {
            $sessData['status']['type'] = 'error';
            $sessData['status']['msg'] = 'Email already exists!';
        } else {
            //validate the uploaded profile photo
            $uploadError = '';
            $photoName = '';
            if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
                $uploadError = 'Please choose a profile photo to upload.';
            } else {
                $tmpName = $_FILES['photo']['tmp_name'];
                $originalName = $_FILES['photo']['name'];
                $imgType = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
                $check = @getimagesize($tmpName);
                if ($check === false) {
                    $uploadError = 'File is not an image.';
                } elseif ($_FILES['photo']['size'] > 5000000) {
                    $uploadError = 'Sorry, your file is too large.';
                } elseif (!in_array($imgType, array('jpg', 'jpeg', 'png'), true)) {
                    $uploadError = 'Sorry, only JPG, JPEG & PNG files are allowed.';
                } else {
                    //store uploads under a generated name so they cannot collide
                    $photoName = 'guide_' . uniqid() . '.' . $imgType;
                }
            }

            if ($uploadError !== '') {
                $sessData['status']['type'] = 'error';
                $sessData['status']['msg'] = $uploadError;
            } else {
                $destFile = 'img/' . $photoName;
                if (!move_uploaded_file($tmpName, $destFile)) {
                    $sessData['status']['type'] = 'error';
                    $sessData['status']['msg'] = 'Sorry, there was an error uploading your file.';
                } else {
                    $served = implode(',', $validPlaces);
                    $userData = array(
                        'first_name' => $firstName,
                        'last_name' => $lastName,
                        'email' => $email,
                        'password' => password_hash($password, PASSWORD_DEFAULT),
                        'rate' => $rate,
                        'owns_car' => $ownsCar,
                        'description' => $description,
                        'languages' => $languages,
                        'picURL' => $photoName,
                        'served_places' => $served,
                        'type' => "guide"
                    );
                    $insert = $user->insert($userData);

                    //set status based on data insert
                    if ($insert) {
                        require_once __DIR__ . '/config.php';
                        $placesSaved = true;
                        foreach ($validPlaces as $value) {
                            if (!db_exec($db, 'INSERT INTO servedplaces (id, place) VALUES (?, ?)', array((int)$insert, $value))) {
                                $placesSaved = false;
                                break;
                            }
                        }

                        if ($placesSaved) {
                            $sessData['status']['type'] = 'success';
                            $sessData['status']['msg'] = 'You have registered successfully!';
                        } else {
                            $sessData['status']['type'] = 'error';
                            $sessData['status']['msg'] = 'Your account was created, but we could not save your places. Please contact support.';
                        }
                    } else {
                        @unlink($destFile);
                        $sessData['status']['type'] = 'error';
                        $sessData['status']['msg'] = 'Some problem occurred, please try again.';
                    }
                }
            }
        }
    }
    //store signup status into the session
    $_SESSION['sessData'] = $sessData;
    $redirectURL = ($sessData['status']['type'] == 'success') ? 'index.php' : 'signUpGuide.php';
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
