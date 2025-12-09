<?php
/**
 * Created by PhpStorm.
 * User: Edd
 * Date: 3/19/2020
 * Time: 9:38 AM
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_REQUEST['action']) && !empty($_REQUEST['action'])) {
    $action = $_REQUEST['action'];

    if ($action == 1 && isset($_REQUEST['userId']) && isset($_REQUEST['orderId']) && isset($_REQUEST['reportType']) && isset($_SESSION['y']) && isset($_SESSION['z'])) { // generate result report
        require_once 'Utility/ResultReportClient.php';
        require_once 'DOS/Proxy.php';

        $key = $_SESSION['y'];
        $iv = $_SESSION['z'];
        $proxy = new Proxy(array(
            "Key" => $key,
            "InitVector" => $iv,
            "EncData" => array(
                "orderId" => $_REQUEST['orderId'],
                "reportType" => $_REQUEST['reportType'],
                "userId" => $_REQUEST['userId']
            )
        ));
        $proxy->decrypt();
        $rawData = $proxy->getRawData();

        $viewMultiple = false;

//        $userId = $rawData['userId'];
//        $viewOrderIds = array($rawData['orderId']);
//        $reportType = $rawData['reportType'];
        $userId = $_REQUEST['userId'];
        $viewOrderIds = array($_REQUEST['orderId']);
        $reportType = $_REQUEST['reportType'];

        $reportClient = new ResultReportClient($userId, $viewMultiple, $viewOrderIds, false, $reportType);

    } else if ($action == 2) { // logout
        $_SESSION = array();
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }
        if (session_status() == PHP_SESSION_ACTIVE) {
            session_destroy();
        }
        echo 1;
    } else {
        // error
    }
} else {
    // error
}