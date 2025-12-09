<?php
/**
 * Created by PhpStorm.
 * User: Edd
 * Date: 3/27/2020
 * Time: 9:56 AM
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'Utility/Auth.php';
require_once 'DOS/Proxy.php';
if (isset($_POST['action']) && !empty($_POST['action'])) {
    $action = $_POST['action'];

    if ($action == 1) {

        /*if (isset($_SESSION['patientName']) && isset($_SESSION['email']) && isset($_SESSION['id']) && isset($_SESSION['verificationCode'])
            && isset($_SESSION['patientNo']) && isset($_SESSION['patientId']) && isset($_SESSION['subscriberId']) && isset($_SESSION['dob'])
            && array_key_exists("symptoms", $_SESSION) && isset($_SESSION['y']) && isset($_SESSION['z'])) {*/
        if (isset($_SESSION['id']) && isset($_SESSION['orderId']) && isset($_SESSION['y']) && isset($_SESSION['z'])) {


            if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
                $ip = $_SERVER['HTTP_CLIENT_IP'];
            } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) { // It is a proxy address
                $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
            } else {
                $ip = $_SERVER['REMOTE_ADDR'];
            }
            $ip = ip2long($ip);

            // update the active flag on the order
            $key = "";
            $iv = "";
            if (array_key_exists("y", $_SESSION)) {
                $key = $_SESSION['y'];
                //unset($_SESSION['y']);
            }
            if (array_key_exists("z",$_SESSION)) {
                $iv = $_SESSION['z'];
                //unset($_SESSION['z']);
            }
            $proxy = new Proxy(array(
                "Key" => $key,
                "InitVector" => $iv,
                "EncData" => array(
                    "orderId" => $_SESSION['orderId'],
                    "id" => $_SESSION['id']
                )
            ));
            $proxy->decrypt();
            $rawData = $proxy->getRawData();

            $orderId = $rawData['orderId'];
            $userId = $rawData['id'];

            require_once 'DAOS/EntryOrderDAO.php';
            EntryOrderDAO::activateOrder($orderId);

            echo 1;

        } else {
            Auth::destroySession();
            echo 3;
            die();
        }
    } else if ($action == 2) {
        echo 4;
        Auth::destroySession();
        die();
    }
} else {
    // error
    echo 5;
    Auth::destroySession();
    die();
}



