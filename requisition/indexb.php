<?php
/**
 * Created by PhpStorm.
 * User: Edd
 * Date: 3/17/2020
 * Time: 4:18 PM
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_REQUEST['action']) && !empty($_REQUEST['action'])) {
    $action = $_REQUEST['action'];

    if ($action == 1) { // generate label
        if (isset($_REQUEST['orderId']) && isset($_SESSION['id'])) {
            require_once 'DOS/PatientLabelReportFactory.php';
            $aryData = array(
                "userId" => $_SESSION['id'],
                "idOrders" => $_REQUEST['orderId'],
                "numLabels" => 1
            );

            $factory = new PatientLabelReportFactory();

            $arySettings = array(
                //'PrintReport' => true,
                'ExcludeHeaders' => true,
                'Base64Encode' => true
            );

            $factory->startFactory($aryData, $arySettings);

        }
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

    } else if ($action == 3) {
        $b64Doc = base64_encode(file_get_contents("HologicPatientFactSheet.pdf"));
        echo $b64Doc;
    } else if ($action == 4) {
        require_once 'Utility/RequisitionReportClient.php';

        $reportClient = new RequisitionReportClient($_REQUEST['orderId'], $_REQUEST['id'], 4, false);

        /*if (isset($_REQUEST['orderId']) && isset($_SESSION['id'])) {
            require_once 'DOS/PatientLabelReportFactory.php';
            $aryData = array(
                "userId" => $_SESSION['id'],
                "idOrders" => $_REQUEST['orderId'],
                "numLabels" => 1
            );

            $factory = new PatientLabelReportFactory();

            $arySettings = array(
                //'PrintReport' => true,
                'ExcludeHeaders' => true,
                'Base64Encode' => true
            );

            $factory->startFactory($aryData, $arySettings);

        }*/
    } else {
        // error
    }

}

