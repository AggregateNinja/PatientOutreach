<?php
/**
 * Created by PhpStorm.
 * User: Edd
 * Date: 4/7/2020
 * Time: 2:57 PM
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'Utility/Auth.php';
require_once 'DOS/Proxy.php';
$dteNow = new DateTime("now", new DateTimeZone("EDT"));
if (isset($_POST['email']) && isset($_POST['vc']) && isset($_POST['y']) && isset($_POST['z'])
    && isset($_POST['httpHost']) && isset($_POST['requestUri']) && isset($_POST['currDatetime']) && isset($_POST['d'])
    && isset($_POST['inputPassword1']) && isset($_POST['inputPassword2'])
    && !empty($_POST['email']) && !empty($_POST['vc']) && !empty($_POST['y']) && !empty($_POST['z'])
    && !empty($_POST['httpHost']) && !empty($_POST['requestUri']) && !empty($_POST['currDatetime']) && !empty($_POST['d'])
    && !empty($_POST['inputPassword1']) && !empty($_POST['inputPassword2'])
    && $_POST['httpHost'] == $_SERVER['HTTP_HOST'] && $_POST['requestUri'] == '/patients/password-recovery/change/index.php') {

    $password1 = $_POST['inputPassword1'];
    $password2 = $_POST['inputPassword2'];

    if (isset($_SESSION['e']) && isset($_SESSION['vc']) && isset($_SESSION['y']) && isset($_SESSION['z']) && isset($_SESSION['d']) && isset($_SESSION['valid'])
        && !empty($_SESSION['e']) && !empty($_SESSION['vc']) && !empty($_SESSION['y']) && !empty($_SESSION['z']) && !empty($_SESSION['d']) && $_SESSION['valid'] == 1) {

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
        $verificationCode = $rawData['verificationCode'];
        $dteDateSent = new DateTime($rawData['dateSent'], new DateTimeZone("EDT"));

        $interval = $dteDateSent->diff($dteNow);
        $days = $interval->format('%a');
        $hours = $interval->format('%h');

        $dteResetSubmitted = new DateTime($_POST['currDatetime'], new DateTimeZone("EDT"));

        $interval = $dteResetSubmitted->diff($dteNow);
        $submittedDays = $interval->format('%a');
        $submittedHours = $interval->format('%h');

        if ($days <= 0 && $hours <= 6 && $submittedDays <= 0 && $submittedHours <= 3) {
            if ($password1 == $password2 && strlen($password1) >= 6) {
                require_once 'DAOS/UserDAO.php';

                $userDAO = new UserDAO(array("email" => $email));
                $userDAO->getUserByEmail();
                $user = $userDAO->User;

                if (isset($user) && isset($user->idUsers) && $user instanceof PatientUser == true) {

                    $auth = new Auth(array("redirect" => false));
                    $auth->setLoginCredentials($email, $password1);
                    $auth->generateNewHash();

                    $hashedPassword = $auth->Password;
                    $userSalt = $auth->Salt;

                    $userDAO->resetPassword($hashedPassword, $userSalt, $user->idUsers);

                    Auth::destroySession();
                    header("Location: /patients/password-recovery/change/reset.php");
                    die();

                } else {
                    // error - user not found
                    $_SESSION['errMsg']['email'] = "Account not found";
                    header("Location: /patients/password-recovery/change/");
                    die();
                }
            } else {
                // error - passwords don't match or not long enough
                if ($password1 != $password2) {
                    $_SESSION['errMsg']['password'] = "Passwords do not match";
                } else if (strlen($password1) < 6) {
                    $_SESSION['errMsg']['password'] = "Invalid password";
                }

                header("Location: /patients/password-recovery/change/");
                die();
            }

        } else {
            // error - reset password code expired
            $_SESSION['errMsg']['expired'] = "The security code has expired";
            header("Location: /patients/password-recovery/change/");
            die();
        }

    } else {
        // error - session variables not set
        Auth::destroySession();
        header("Location: /patients/login/");
        die();
    }
} else {
    Auth::destroySession();
    header("Location: /patients/login/");
    die();
}

