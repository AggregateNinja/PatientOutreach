<?php
/**
 * Created by PhpStorm.
 * User: eboss
 * Date: 7/22/2025
 * Time: 11:51 AM
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
//require 'vendor/autoload.php';
//require_once 'AuthorizeNet/constants/SampleCodeConstants.php';
//use net\authorize\api\contract\v1 as AnetAPI;
//use net\authorize\api\controller as AnetController;

//define("AUTHORIZENET_LOG_FILE", "phplog");


if (isset($_POST['action']) && $_POST['action'] == 2) { // logout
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
} else if (isset($_SESSION['id'])) {
    require_once 'Utility/Authorize.php';

    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) { // It is a proxy address
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    $ip = ip2long($ip);

    $transId = "";
    $errorCode = "";
    $errorMsg = "";
    $paymentSuccessful = false;
    if (!defined('DONT_RUN_SAMPLES')) {
        if (isset($_POST['dataValue']) && isset($_POST['dataDescriptor'])) {
            $dataValue = $_POST['dataValue'];
            $dataDescriptor = $_POST['dataDescriptor'];
            $accession = $_POST['inputKitNumber'];

            $auth = new Authorize();

            $response = $auth->createAnAcceptPaymentTransaction("2.23", $dataDescriptor, $dataValue, $accession);

            if ($response != null) {
                // Check to see if the API request was successfully received and acted upon
                if ($response->getMessages()->getResultCode() == "Ok") {
                    // Since the API request was successful, look for a transaction response and parse it to display the results of authorizing the card
                    $tresponse = $response->getTransactionResponse();

                    if ($tresponse != null && $tresponse->getMessages() != null) {
                        $transId = $tresponse->getTransId();
                        $paymentSuccessful = true;
                        /*echo " Successfully created transaction with Transaction ID: " . $tresponse->getTransId() . "\n";
                        echo " Transaction Response Code: " . $tresponse->getResponseCode() . "\n";
                        echo " Message Code: " . $tresponse->getMessages()[0]->getCode() . "\n";
                        echo " Auth Code: " . $tresponse->getAuthCode() . "\n";
                        echo " Description: " . $tresponse->getMessages()[0]->getDescription() . "\n";*/
                    } else {
                        //echo "Transaction Failed \n";
                        if ($tresponse->getErrors() != null) {
                            $errorCode = $tresponse->getErrors()[0]->getErrorCode();
                            $errorMsg = $tresponse->getErrors()[0]->getErrorText();
                        }
                    }

                } else { // Or, print errors if the API request wasn't successful
                    //echo "Transaction Failed \n";
                    $tresponse = $response->getTransactionResponse();

                    if ($tresponse != null && $tresponse->getErrors() != null) {
                        $errorCode = $tresponse->getErrors()[0]->getErrorCode();
                        $errorMsg = $tresponse->getErrors()[0]->getErrorText();
                    } else {
                        $errorCode = $response->getMessages()->getMessage()[0]->getCode();
                        $errorMsg = $response->getMessages()->getMessage()[0]->getText();
                    }
                }
            } else {
                $errorCode = 0;
                $errorMsg = "No response returned \n";
            }
        }

    }

    if ($paymentSuccessful) {
        /*$proxy = new Proxy(array(
            "RawData" => $_POST
        ));
        $proxy->encrypt();

        $inputFields = array(
            "accession" => $_POST['inputKitNumber'],
            "Ip" => $ip,
            "relationship" => "self"
        );*/
        $isValid = true;
        if (!isset($_POST['inputKitNumber']) || empty($_POST['inputKitNumber'])) {
            $_SESSION['errMsg']['selectedTests'] = "At least one test must be selected";
            $isValid = false;
        }
        if (!isset($_POST['selectedTests']) || empty($_POST['selectedTests'])) {
            $_SESSION['errMsg']['kitNumber'] = "Kit number is required";
            $isValid = false;
        }
        if ($isValid == false) {
            /*$_SESSION['inputFields'] = $proxy->getEncData();
            $_SESSION['y'] = $proxy->getKey();
            $_SESSION['z'] = $proxy->getInitVector();*/
            header("Location: /patients/orderentry/");
            die();
        }

        require_once 'Utility/Auth.php';
        require_once 'Utility/IPatientConfig.php';
        require_once 'DAOS/EntryOrderDAO.php';

        $auth = new Auth(array("IncludeDetailedInfo" => true));
        $user = $auth->User;
        $idUsers = $user->idUsers;

        $currDate = date("m/d/Y");
        $currDateTime = date("m/d/Y h:i A");

        $accession = $_POST['inputKitNumber'];
        $selectedTests = $_POST['selectedTests'];

        $aryOrder = array(
            "active" => 1,
            "reportType" => 1,
            "defaultReportType" => 2,
            "idUsers" => $idUsers,
            "action" => "add",
            "isNewPatient" => 0,
            "isNewSubscriber" => 0,
            "insuranceId" => "",
            "secondaryInsuranceId" => "",
            "currSpecimenDate" => $currDate,
            "idPatients" => $user->Patient->idPatients,
            "UserLocationId" => 0,
            "accession" => $accession,
            "clientId" => IPatientConfig::IdClients,
            "doctorId" => null,
            "specimenDate" => $currDateTime,
            "roomNumber" => "",
            "bedNumber" => "",
            "locationId" => 1,
            "patientSpecies" => 65,
            "idSubscriber" => $user->Patient->subscriber,
            "subscriberLastName" => "",
            "subscriberFirstName" => "",
            "subscriberMiddleName" => "",
            "subscriberId" => "",
            "subscriberDob" => "",
            "subscriberGender" => "Unknown",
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
            "patientSubscriber" => $user->Patient->subscriber,
            //"patientNo" => $inputFields['patientNo'],
            "patientId" => null,
            "patientLastName" => null,
            "patientFirstName" => null,
            "patientMiddleName" => "",
            "patientDob" => null,
            "patientGender" => null,
            "patientSsn" => "",
            "patientEthnicity" => null,
            "patientSmoker" => "",
            "patientHeightFeet" => "",
            "patientHeightInches" => "",
            "patientWeight" => "",
            "patientAddress1" => null,
            "patientAddress2" => null,
            "patientCity" => null,
            "patientState" => null,
            "patientZip" => null,
            "patientPhone" => null,
            "patientWorkPhone" => "",
            "patientRelationship" => "self",
            "patientSource" => 0
        );
        $entryOrder = EntryOrderDAO::createNewOrder($aryOrder, array("Ip" => $ip));

        $proxy = new Proxy(array(
            "Key" => $_SESSION['y'],
            "InitVector" => $_SESSION['z'],
            "RawData" => array("orderId" => $entryOrder->idOrders)
        ));
        $proxy->encrypt();
        $encData = $proxy->getEncData();

        $_SESSION['orderId'] = $encData['orderId'];

        header("Location: /requisition/");
    } else {
        header("Location: /orderentry/index.php?errCode=$errorCode&errMsg=$errorMsg");
    }


} else {
    $_SESSION['inputFields'] = $_POST;
    header("Location: /register/");
    die();
}