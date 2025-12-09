<?php
/**
 * Created by PhpStorm.
 * User: Edd
 * Date: 3/18/2020
 * Time: 3:06 PM
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'Utility/Auth.php';
require_once 'DAOS/PatientDAO.php';
require_once 'DOS/Proxy.php';
require_once 'Utility/IPatientConfig.php';

$directory = IPatientConfig::Directory;

if (isset($_POST['inputId']) && isset($_POST['inputEmail']) && isset($_POST['inputPassword'])
    && isset($_POST['btnSubmit']) && $_POST['btnSubmit'] == "1") {

    $inputId = trim($_POST['inputId']);
    $inputEmail = filter_var(trim($_POST['inputEmail']), FILTER_SANITIZE_EMAIL);
    $inputPassword = trim($_POST['inputPassword']);

    if (!empty($inputId) && !empty($inputEmail) && !empty($inputPassword)) {

        $inputFields = array (
            "email" => $inputEmail,
            "password" => $inputPassword,
            "arNo" => $inputId
        );

        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) { // It is a proxy address
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            $ip = $_SERVER['REMOTE_ADDR'];
        }
        if (isset($ip) && !empty($ip)) {
            $inputFields['Ip'] = $ip;
        }

        $patient = PatientDAO::getPatient($inputFields);

        if ($patient instanceof Patient && isset($patient->idPatients) && !empty($patient->idPatients)) {

            $auth = new Auth($inputFields);

            if ($auth->User instanceof User && $auth->User->isVerified) {
                $responceCode = $auth->login(true, true);

            } else {
                $proxy = new Proxy(array(
                    "RawData" => $_POST
                ));

                $proxy->encrypt();

                $_SESSION['inputFields'] = $proxy->getEncData();
                $_SESSION['y'] = $proxy->getKey();
                $_SESSION['z'] = $proxy->getInitVector();

                $_SESSION['errMsg']['notVerified'] = "Your account has not been verified";
                header("Location: $directory/login/");
                die();
            }

            if ($responceCode == 1) {
                require_once 'DAOS/PendingOrdersDAO.php';
                $pDAO = new PendingOrdersDAO($auth->User->idUsers, array("TypeId" => 4));
                $pendingOrders = $pDAO->getPendingOrders();
                if ($pendingOrders != null && count($pendingOrders) > 0 && $pendingOrders[0]->IsReceipted == false) {
                    $idOrders = $pendingOrders[0]->idOrders;

                    $key = $_SESSION['y'];
                    $iv = $_SESSION['z'];

                    $proxy = new Proxy(array(
                        "Key" => $key,
                        "InitVector" => $iv,
                        "RawData" => array(
                            "orderId" => $idOrders,
                        )
                    ));
                    $proxy->encrypt();
                    $encData = $proxy->getEncData();
                    $_SESSION['orderId'] = $encData['orderId'];
                }


                //header("Location: /patients/results/");
                header("Location: $directory/search/");
                die();
            } else {
                header("Location: $directory/login/?responseCode=$responceCode");
                die();
            }
        } else {
            $proxy = new Proxy(array(
                "RawData" => $_POST
            ));
            $proxy->encrypt();

            $_SESSION['inputFields'] = $proxy->getEncData();
            $_SESSION['y'] = $proxy->getKey();
            $_SESSION['z'] = $proxy->getInitVector();

            $_SESSION['errMsg']['recordLocator'] = "Login information invalid";
            header("Location: /patients/login/");
            die();
        }

    } else {
        header("Location: $directory/login/");
        die();
    }
} else {
    // error
    header("Location: $directory/login/");
    die();
}