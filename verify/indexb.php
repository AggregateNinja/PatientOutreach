<?php
/**
 * Created by PhpStorm.
 * User: Edd
 * Date: 3/20/2020
 * Time: 10:16 AM
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_POST['action']) && isset($_POST['verificationCode']) && isset($_POST['verificationCode2']) && isset($_POST['arNo'])
    && !empty($_POST['action']) && !empty($_POST['verificationCode']) && !empty($_POST['verificationCode2']) && !empty($_POST['arNo'])) {

    $action = $_POST['action'];


    if ($action == 1) {
        require_once 'DAOS/UserDAO.php';

        $aryInput = array(
            "verificationCode" => $_POST['verificationCode'],
            "verificationCode2" => $_POST['verificationCode2'],
            "arNo" => $_POST['arNo']
        );

        if ($aryInput['verificationCode'] != $aryInput['verificationCode2']) {
            echo 4;
        } else {
            $userVerified = UserDAO::verifyWebUser($aryInput);
            echo $userVerified;
        }



    } else {
        // error
        echo 3;
    }


} else {
    // error
    echo 2;
}