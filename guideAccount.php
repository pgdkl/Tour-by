<?php
//start session
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/places.php';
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
            //insert user data in the database
            $dest_folder = "img/";
            $dest_file = $dest_folder . basename($_FILES["photo"]["name"]);
            $uploadOk = 1;
            $img_type = pathinfo($dest_file, PATHINFO_EXTENSION);

            $check = getimagesize($_FILES["photo"]["tmp_name"]);
            if ($check !== false) {
                echo "File is an image - " . $check["mime"] . ".";
                $uploadOk = 1;
            } else {
                echo "File is not an image.";
                $uploadOk = 0;
            }
            // Check if file already exists
            if (file_exists($dest_file)) {
                echo "Sorry, file already exists.";
                $uploadOk = 0;
            }
            // Check file size
            if ($_FILES["photo"]["size"] > 5000000) {
                echo "Sorry, your file is too large.";
                $uploadOk = 0;
            }
            // Allow certain file formats
            if ($img_type != "jpg" && $img_type != "png" && $img_type != "jpeg"
            ) {
                echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
                $uploadOk = 0;
            }
            // Check if $uploadOk is set to 0 by an error
            if ($uploadOk == 0) {
                echo "Sorry, your file was not uploaded.";
                // if everything is ok, try to upload file
            } else {
                if (move_uploaded_file($_FILES["photo"]["tmp_name"], $dest_file)) {
                    echo "The file " . basename($_FILES["photo"]["name"]) . " has been uploaded.";
                } else {
                    echo "Sorry, there was an error uploading your file.";
                }
            }
            $served = implode(',', $validPlaces);
            $userData = array(
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $email,
                'password' => md5($password),
                'rate' => $_POST['rate'],
                'owns_car' => $_POST['car'],
                'description' => $description,
                'languages' => $_POST['languages'],
                'picURL' => ($_FILES['photo']['name']),
                'served_places' => $served,
                'type' => "guide"
            );
            $insert = $user->insert($userData);

            //set status based on data insert
            if ($insert) {
                echo $insert;
                include 'config.php';
                foreach ($validPlaces as $value) {
                    echo 'here';
                    $qu = "insert into servedplaces(id, place) values(" . $insert . ",'" . $value . "')";
                    if ($db->query($qu) == FALSE) {
                        die($db->error);
                    };
                }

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
    $redirectURL = ($sessData['status']['type'] == 'success') ? 'index.php' : 'signUpGuide.php';
    //redirect to the home/registration page
    redirect($redirectURL);
} elseif (isset($_POST['loginSubmit'])) {
    //check whether login details are empty
    if (!empty($_POST['email']) && !empty($_POST['password'])) {
        //get user data from user class
        $conditions['where'] = array(
            'email' => $_POST['email'],
            'password' => md5($_POST['password']),
            'status' => '1'
        );
        $conditions['return_type'] = 'single';
        $userData = $user->getRows($conditions);
        //set user data and status based on login credentials
        if ($userData) {
            $sessData['userLoggedIn'] = TRUE;
            $sessData['userID'] = $userData['id'];
            $sessData['status']['type'] = 'success';
            $sessData['status']['msg'] = 'Welcome ' . $userData['first_name'] . '!';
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
    //remove session data
    unset($_SESSION['sessData']);
    session_destroy();
    //store logout status into the ession
    $sessData['status']['type'] = 'success';
    $sessData['status']['msg'] = 'You have logout successfully from your account.';
    $_SESSION['sessData'] = $sessData;
    //redirect to the home page
    redirect('index.php');
} else {
    //redirect to the home page
    redirect('index.php');
}
