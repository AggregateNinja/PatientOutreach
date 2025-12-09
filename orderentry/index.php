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



if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
    $ip = $_SERVER['HTTP_CLIENT_IP'];
} elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) { // It is a proxy address
    $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
} else {
    $ip = $_SERVER['REMOTE_ADDR'];
}
$ip = ip2long($ip);

require_once 'DOS/Proxy.php';
require_once 'DAOS/UserDAO.php';
require_once 'Utility/Auth.php';
require_once 'DAOS/OrderSearchDAO.php';
require_once 'Utility/IPatientConfig.php';
require_once 'Utility/PatientPageClient.php';

$key = "";
$iv = "";
if (array_key_exists("y", $_SESSION) && array_key_exists("z",$_SESSION)) {
    $key = $_SESSION['y'];
    $iv = $_SESSION['z'];

    require_once 'DOS/Proxy.php';
    $proxy = new Proxy(array(
        "Key" => $key,
        "InitVector" => $iv,
        "EncData" => $_SESSION
    ));
    $proxy->decrypt();
    $userData = $proxy->getRawData();
}


/*$auth = new Auth(array("IncludeDetailedInfo" => true));
$user = $auth->User;
$idUsers = $user->idUsers;*/



$pageClient = new PatientPageClient();
//echo "PatientId: " . $pageClient->User->Patient;

$pageClient->addStylesheet("css/styles.css");
$pageClient->addScript("js/scripts.js");
$pageClient->startPagePrint();

$pageClient->printPageHeader();


$inputFields = array(
    "inputKitNumber" => "",
    "selectedTests" => ""
);


$userDAO = new UserDAO(array("userId" => 14));
$aryCommonTests = $userDAO->getUserCommonTests();
$htmlTests = "";
if (count($aryCommonTests) > 0) {
    foreach($aryCommonTests as $testId => $test) {
        $htmlTests .= "<div class=\"form-row\">
            <div class=\"col\">
                <p class=\"text-center\">" . $test->number . "</p>
            </div>
            <div class=\"col-7\">
                <p class=\"text-left\">" . $test->name . "</p>
            </div>
            <div class=\"col\">
                <input class=\"form-check-input commonTests\" type=\"checkbox\" name=\"commonTests[]\" id=\"" . $test->idtests . "\" value=\"" . $test->idtests . "::" . $test->testType . "\">
            </div>
        </div>";
    }

} else {
    $htmlTests = "<div class=\"form-row\">
            <div class=\"col\">
                Tests are unavailable at this time.
            </div>
        </div>";
}

$errorCode = "";
$errorMessage = "";
if (isset($_GET['errCode'])) {
    $errorCode = $_GET['errCode'];
}
if (isset($_GET['errMsg'])) {
    $errorMessage = $_GET['errMsg'];
}

?>
<input type="hidden" name="errCode" id="errCode" value="<?php echo $errorCode ?>" />
<input type="hidden" name="errMsg" id="errMsg" value="<?php echo $errorMessage ?>" />
<script type="text/javascript" src="https://jstest.authorize.net/v3/AcceptUI.js" charset="utf-8"></script>
<div class="container">
    <div class="row">
        <div class="col">
            <p class="text-center"><strong>Submit new order for laboratory test kit</strong></p>
        </div>
    </div>
    <form action="indexb.php" method="post" id="paymentForm">
        <div class="form-group">
            <label for="inputKitNumber" class="sr-only">Kit Number</label>
            <input type="text" id="inputKitNumber" name="inputKitNumber" class="form-control" placeholder="Kit Number" value="<?php echo $inputFields['inputKitNumber'] ?>" required autofocus>
        </div>

        <div class="form-row">
            <div class="col">
                <div class="form-row">
                    <div class="col">
                        <p class="text-center"><strong>#</strong></p>
                    </div>
                    <div class="col-7">
                        <p class="text-left"><strong>Test Name</strong></p>
                    </div>
                    <div class="col">
                        <p class="text-center"><strong>Select Test</strong></p>
                    </div>
                </div>
                <?php echo $htmlTests; ?>
            </div>
            <div class="col">
                <div class="form-row">
                    <div class="col">
                        <p class="text-center"><strong>Selected Tests</strong></p>
                    </div>
                </div>
                <div class="form-row">
                    <div class="col" id="selectedTestsSection">
                        <div class="form-row" id="selectedTestRowHeader">
                            <div class="col"></div>
                            <div class="col">
                                <p class="text-center"><strong>#</strong></p>
                            </div>
                            <div class="col-7">
                                <p class="text-left"><strong>Test Name</strong></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!--<button class="btn btn-lg btn-danger" type="submit" name="btnSubmit" value="1">Submit</button>-->
        <input type="hidden" name="dataDescriptor" id="dataDescriptor" />
        <input type="hidden" name="dataValue" id="dataValue" />
        <button type="button"
                class="AcceptUI btn btn-lg btn-danger"
                data-billingAddressOptions='{"show":true, "required":false}'
                data-apiLoginID="2g2Yb7E2"
                data-clientKey="3whw2LsNWPYBpLVn44bp2n58eVWeeNfk222Hk92SQfPC3668dN3FVy2wqW3WAwrC"
                data-acceptUIFormBtnTxt="Submit"
                data-acceptUIFormHeaderTxt="Card Information"
                data-paymentOptions='{"showCreditCard": true, "showBankAccount": false}'
                data-responseHandler="responseHandler">Continue to Payment
        </button>
    </form>
</div>

    <script type="text/javascript">
        function responseHandler(response) {
            if (response.messages.resultCode === "Error") {
                var i = 0;
                while (i < response.messages.message.length) {
                    console.log(
                        response.messages.message[i].code + ": " +
                        response.messages.message[i].text
                    );
                    i = i + 1;
                }
            } else {
                paymentFormUpdate(response.opaqueData);
            }
        }
        function paymentFormUpdate(opaqueData) {
            document.getElementById("dataDescriptor").value = opaqueData.dataDescriptor;
            document.getElementById("dataValue").value = opaqueData.dataValue;

            /*document.getElementById("cardNumber").value = "";
            document.getElementById("expMonth").value = "";
            document.getElementById("expYear").value = "";
            document.getElementById("cardCode").value = "";
            document.getElementById("accountNumber").value = "";
            document.getElementById("routingNumber").value = "";
            document.getElementById("nameOnAccount").value = "";
            document.getElementById("accountType").value = "";*/

            document.getElementById("paymentForm").submit();
        }
    </script>
<?php
$pageClient->endPagePrint();