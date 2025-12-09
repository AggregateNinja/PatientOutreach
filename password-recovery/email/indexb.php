<?php
/**
 * Created by PhpStorm.
 * User: Edd
 * Date: 4/7/2020
 * Time: 10:54 AM
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'Utility/Auth.php';

// check that the verification code and email address match what is in the database and flag the account as active
$_SESSION['valid'] = 0;
$dteNow = new DateTime("now", new DateTimeZone("EDT"));

if (isset($_POST['email']) && isset($_POST['vc']) && isset($_POST['y']) && isset($_POST['z'])
    && isset($_POST['httpHost']) && isset($_POST['requestUri']) && isset($_POST['verificationCode']) && isset($_POST['d'])
    && !empty($_POST['email']) && !empty($_POST['vc']) && !empty($_POST['y']) && !empty($_POST['z'])
    && !empty($_POST['httpHost']) && !empty($_POST['requestUri']) && !empty($_POST['verificationCode']) && !empty($_POST['d'])
    && $_POST['httpHost'] == $_SERVER['HTTP_HOST'] && $_POST['requestUri'] == '/patients/password-recovery/email/index.php') {

    //echo "<pre>"; print_r($_POST); echo "</pre>";

    require_once 'DOS/Proxy.php';
    require_once 'DAOS/UserDAO.php';


    $proxy = new Proxy(array(
        "Key" => $_POST['y'],
        "InitVector" => $_POST['z'],
        "EncData" => array(
            "email" => $_POST['email'],
            "verificationCode" => $_POST['vc'],
            "dateSent" => $_POST['d']
        )
    ));
    $proxy->decrypt();
    $rawData = $proxy->getRawData();

    $email = $rawData['email'];
    $verificationCode = $_POST['verificationCode'];
    $verificationCode2 = $rawData['verificationCode'];

    $dteDateSent = new DateTime($rawData['dateSent'], new DateTimeZone("EDT"));

    $interval = $dteDateSent->diff($dteNow);
    $days = $interval->format('%a');
    $hours = $interval->format('%h');
    $minutes = $interval->format('%i');

    if ($days <= 0 && $hours <= 6) {
        if ($verificationCode === $verificationCode2) {
            $userDAO = new UserDAO(array("email" => $email));
            $userDAO->getUserByEmail();
            $user = $userDAO->User;

            if ($user->verificationCode === $verificationCode && $user->email === $email) {
                $_SESSION['e'] = $_POST['email'];
                $_SESSION['vc'] = $_POST['vc'];
                $_SESSION['y'] = $_POST['y'];
                $_SESSION['z'] = $_POST['z'];
                $_SESSION['d'] = $_POST['d'];
                $_SESSION['valid'] = 1;
                header("Location: /patients/password-recovery/change/");
                die();
            } else {
                // error - user entered verification code doesn't match verification code in database
                //      or url decrypted email doesn't match email in database
                Auth::destroySession();
                header("Location: /patients/login/?err=4");
                die();
            }
        } else {
            // error - user entered verification code doesn't match url decrypted verification code
            Auth::destroySession();
            header("Location: /patients/login/?err=3");
            die();
        }
    } else {
        // error - reset password code expired
        Auth::destroySession();
        header("Location: /patients/login/?err=2");
        die();
    }
} else {
    // error - post fields missing
    Auth::destroySession();
    header("Location: /patients/login/?err=1");
    die();
}