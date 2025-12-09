<?php
/**
 * Created by PhpStorm.
 * User: Edd
 * Date: 3/20/2020
 * Time: 10:51 AM
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
function getIpAddress() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) { // It is a proxy address
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    if (isset($ip) && $ip != null && !empty($ip)) {
        return ip2long($ip);
    }
    return null;
}

if (isset($_POST['action']) && isset($_POST['verificationCode']) && isset($_POST['arNo'])
    && !empty($_POST['action']) && !empty($_POST['verificationCode']) && !empty($_POST['arNo'])) {

    $action = $_POST['action'];

    if ($action == 1) {
        require_once 'DAOS/UserDAO.php';
        require_once 'DAOS/AdminDAO.php';

        $arNo = $_POST['arNo'];
        $verificationCode = $_POST['verificationCode'];

        $userDAO = new UserDAO(array());
        $patientUser = $userDAO->getPatientUserByArNo($arNo);

        if ($patientUser instanceof PatientUser && $patientUser->verificationCode == $verificationCode) {
            $idUsers = $patientUser->idUsers;
            $typeId = $patientUser->typeId;
            $adminDAO = new AdminDAO();
            $adminDAO->deleteUser($idUsers, $typeId, getIpAddress());
            echo $patientUser->firstName . " " . $patientUser->lastName;
        } else {
            echo 4;
        }
    } else {
        echo 3;
    }
} else {
    echo 2;
}