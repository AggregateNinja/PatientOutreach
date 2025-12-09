<?php
/**
 * Created by PhpStorm.
 * User: Edd
 * Date: 3/31/2020
 * Time: 9:24 AM
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_POST['action']) && !empty($_POST['action']) && isset($_SESSION['y']) && isset($_SESSION['z']) && isset($_SESSION['id'])) {
    $action = $_POST['action'];
    require_once 'DOS/Proxy.php';

    if ($action == 1 && isset($_POST['orderId']) && isset($_POST['reportType'])) {
        // view single report

        $key = $_SESSION['y'];
        $iv = $_SESSION['z'];
        $orderId = $_POST['orderId'];
        $reportType = $_POST['reportType'];

        $proxy = new Proxy(array(
            "Key" => $key,
            "InitVector" => $iv,
            "RawData" => array(
                "orderId" => $orderId,
                "reportType" => $reportType,
                "userId" => $_SESSION['id']
            )
        ));
        $proxy->encrypt();
        $encData = $proxy->getEncData();
        $_SESSION['orderId'] = $encData['orderId'];
        $_SESSION['reportType'] = $encData['reportType'];
        echo 1;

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
    } else if ($action == 3) { // reprint requisition and barcode label
        require_once 'DAOS/PendingOrdersDAO.php';


        $key = $_SESSION['y'];
        $iv = $_SESSION['z'];
        $userId = $_SESSION['id'];

        $proxy = new Proxy(array(
            "Key" => $key,
            "InitVector" => $iv,
            "EncData" => array(
                "userId" => $_SESSION['id']
            )
        ));
        $proxy->decrypt();
        $rawData = $proxy->getRawData();


        $pendingDAO = new PendingOrdersDAO($rawData['userId'], array("TypeId" => 4));
        $aryOrders = $pendingDAO->getPendingOrders();

        if ($aryOrders != null && count($aryOrders) > 0 && $aryOrders[0]->IsReceipted == false) {
            $order = $aryOrders[0];
            $idOrders = $order->webOrderId;

            $proxy = new Proxy(array(
                "Key" => $key,
                "InitVector" => $iv,
                "RawData" => array(
                    "orderId" => $idOrders,
                    "id" => $rawData['userId']
                )
            ));
            $proxy->encrypt();
            $encData = $proxy->getEncData();
            foreach ($encData as $key => $value) {
                $_SESSION[$key] = $value;
            }

            echo 1;
        } else {
            echo 2;
        }

    } else if ($action == 4) { // request new lab test/web order
        require_once 'DAOS/EntryOrderDAO.php';
        require_once 'DAOS/TestDAO.php';
        require_once 'DOS/Proxy.php';
        require_once 'DAOS/UserDAO.php';
        require_once 'Utility/IPatientConfig.php';
        require_once 'DAOS/PendingOrdersDAO.php';

        $key = $_SESSION['y'];
        $iv = $_SESSION['z'];

        $proxy = new Proxy(array(
            "Key" => $key,
            "InitVector" => $iv,
            "EncData" => array(
                "userId" => $_SESSION['id']
            )
        ));
        $proxy->decrypt();
        $rawData = $proxy->getRawData();
        $idUsers = $rawData['userId'];

        $dteCurrDate = new DateTime();
        $currDate = $dteCurrDate->format("m/d/T");
        $currDateTime = $dteCurrDate->format("m/d/Y h:i A");

        $pendingDAO = new PendingOrdersDAO($idUsers, array("TypeId" => 4));
        $aryOrders = $pendingDAO->getPendingOrders();

        $valid = true;
        if (count($aryOrders) > 0) {
            $done = false;
            for($i = 0; $i < count($aryOrders) && !$done; $i++) {
                $currOrder = $aryOrders[$i];
                if ($currOrder->IsReceipted == false) {
                    $done = true;
                    $dteOrderDate = new DateTime($currOrder->orderDate);
                    $diff = $dteCurrDate->diff($dteOrderDate);
                    $hours = ($diff->d * 24) + $diff->h;

                    //error_log("Days: " . $diff->d . ", Hours: " . $diff->h . ", Total Hours: " . (($diff->d * 24) + $diff->h));

                    if ($hours < 24) {
                        $valid = false;
                    }


                }
            }
        }

        if ($valid) {
            if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
                $ip = $_SERVER['HTTP_CLIENT_IP'];
            } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) { // It is a proxy address
                $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
            } else {
                $ip = $_SERVER['REMOTE_ADDR'];
            }
            $ip = ip2long($ip);

            $aryUserDAO = array(
                "userId" => $idUsers,
                "typeId" => 4,
                "ip" => $ip
            );
            $userDAO = new UserDAO($aryUserDAO, array("IncludeDetailedInfo" => true));
            $userDAO->getUser();
            $idPatients = $userDAO->User->idPatients;
            $idSubscriber = $userDAO->User->subscriber;


            $accession = EntryOrderDAO::getNewAccession();

            $covidTest = array_values(TestDAO::getTests(array("numberExact" => IPatientConfig::CovidTestNumber)))[0];

            if (isset($covidTest) && $covidTest instanceof Test) {
                // "1403::0::0::45::LDT-SARS-CoV-2" - idtests::promptPOC::testType::number::name
                $selectedTests = array(
                    $covidTest->idtests . "::0::" . $covidTest->testType . "::" . $covidTest->number . "::" . $covidTest->name
                );

                // Create Web Order
                $aryOrder = array(
                    "active" => 1,
                    "reportType" => 2,
                    "defaultReportType" => 2,
                    "idUsers" => $idUsers,
                    "action" => "add",
                    "isNewPatient" => 0,
                    "isNewSubscriber" => 0,
                    "insuranceId" => "",
                    "secondaryInsuranceId" => "",
                    "currSpecimenDate" => $currDate,
                    "idPatients" => $idPatients,
                    "UserLocationId" => 0,
                    "accession" => $accession,
                    "clientId" => 1,
                    "doctorId" => null,
                    "specimenDate" => $currDateTime,
                    "roomNumber" => "",
                    "bedNumber" => "",
                    "locationId" => 1,
                    "patientSpecies" => 65,
                    "idSubscriber" => $idSubscriber,
                    "subscriberLastName" => "",
                    "subscriberFirstName" => "",
                    "subscriberMiddleName" => "",
                    "subscriberId" => $idSubscriber,
                    "subscriberDob" => "",
                    "subscriberGender" => "",
                    "subscriberSsn" => "",
                    "subscriberAge" => "",
                    "subscriberAddress1" => "",
                    "subscriberAddress2" => "",
                    "subscriberCity" => "",
                    "subscriberState" => "",
                    "subscriberZip" => "",
                    "subscriberPhone" => "",
                    "subscriberWorkPhone" => "",
                    "insurance" => null,
                    "secondaryInsurance" => null,
                    "policyNumber" => null,
                    "secondaryPolicyNumber" => null,
                    "groupNumber" => null,
                    "secondaryGroupNumber" => null,
                    "medicareNumber" => null,
                    "medicaidNumber" => null,
                    "selectedTests" => $selectedTests,
                    "orderComment" => "",
                    "patientSubscriber" => $idSubscriber,
                    "patientId" => $idPatients,
                    "patientLastName" => "",
                    "patientFirstName" => "",
                    "patientMiddleName" => "",
                    "patientDob" => "",
                    "patientGender" => "",
                    "patientSsn" => "",
                    "patientEthnicity" => "",
                    "patientSmoker" => "",
                    "patientHeightFeet" => "",
                    "patientHeightInches" => "",
                    "patientWeight" => "",
                    "patientAddress1" => "",
                    "patientAddress2" => "",
                    "patientCity" => "",
                    "patientState" => "",
                    "patientZip" => "",
                    "patientPhone" => "",
                    "patientWorkPhone" => "",
                    "patientRelationship" => "",
                    "patientSource" => 0
                );

                /*foreach ($aryOrder as $key => $value) {
                    error_log($key . ": " . $value);
                }*/

                $entryOrder = EntryOrderDAO::createNewOrder($aryOrder, array("Ip" => $ip));

                if (!is_numeric($entryOrder)) {
                    $proxy = new Proxy(array(
                        "Key" => $key,
                        "InitVector" => $iv,
                        "RawData" => array(
                            "orderId" => $entryOrder->idOrders
                        )
                    ));
                    $proxy->encrypt();
                    $encData = $proxy->getEncData();
                    $_SESSION['orderId'] = $encData['orderId'];

                    echo 1;
                } else {
                    echo 2;
                }
            }
        } else{
            echo 3;
        }



    } else {
        echo 2;
    }
} else {
    // error
    echo 3;
}