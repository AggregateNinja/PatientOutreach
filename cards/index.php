<?php
/**
 * Created by PhpStorm.
 * User: Edd
 * Date: 3/23/2022
 * Time: 2:34 PM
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
require_once 'Utility/IPatientConfig.php';
require_once 'Utility/PatientPageClient.php';
require_once 'DAOS/EntryOrderDAO.php';

$auth = new Auth(array("IncludeDetailedInfo" => true));
$user = $auth->User;
//$idUsers = $user->idUsers;
$idUsers = $_SESSION['id'];

$key = $_SESSION['y'];
$iv = $_SESSION['z'];

$pageClient = new PatientPageClient();
$pageClient->addStylesheet("css/cards.css");
$pageClient->addScript("js/cards.js?v=3");
$pageClient->startPagePrint();
$pageClient->printPageHeader();

$licenseFrontError = "";
$licenseFrontFileTypeError = "";
$licenseFrontFileSizeError = "";
$licenseFrontInputClass = "";

$licenseBackError = "";
$licenseBackFileTypeError = "";
$licenseBackFileSizeError = "";
$licenseBackInputClass = "";

$insuranceFileTypeError = "";
$insuranceFileSizeError = "";
$insuranceInputClass = "";


if (array_key_exists("licenseFront", $pageClient->ErrorMessages)) {
    $licenseFrontError = "<span class=\"error_message\" id=\"licenseFrontError\" style=\"text-align: center; display: block;\">" . $pageClient->ErrorMessages['licenseFront'] . "</span>";
    $licenseFrontInputClass = "error_input";
} else {
    if (array_key_exists("licenseFrontFileType", $pageClient->ErrorMessages)) {
        $licenseFrontFileTypeError = "<span class=\"error_message\" id=\"licenseFrontTypeError\" style=\"text-align: center; display: block;\">" . $pageClient->ErrorMessages['licenseFrontFileType'] . "</span>";
        $licenseFrontInputClass = "error_input";
    }
    if (array_key_exists("licenseFrontFileSize", $pageClient->ErrorMessages)) {
        $licenseFrontFileSizeError = "<span class=\"error_message\" id=\"licenseFrontFileSizeError\" style=\"text-align: center; display: block;\">" . $pageClient->ErrorMessages['licenseFrontFileSize'] . "</span>";
        $licenseFrontInputClass = "error_input";
    }
}

if (array_key_exists("licenseBack", $pageClient->ErrorMessages)) {
    $licenseBackError = "<span class=\"error_message\" id=\"licenseBackError\" style=\"text-align: center; display: block;\">" . $pageClient->ErrorMessages['licenseBack'] . "</span>";
    $licenseBackInputClass = "error_input";
} else {
    if (array_key_exists("licenseBackFileType", $pageClient->ErrorMessages)) {
        $licenseBackFileTypeError = "<span class=\"error_message\" id=\"licenseBackTypeError\" style=\"text-align: center; display: block;\">" . $pageClient->ErrorMessages['licenseBackFileType'] . "</span>";
        $licenseBackInputClass = "error_input";
    }
    if (array_key_exists("licenseBackFileSize", $pageClient->ErrorMessages)) {
        $licenseBackFileSizeError = "<span class=\"error_message\" id=\"licenseBackFileSizeError\" style=\"text-align: center; display: block;\">" . $pageClient->ErrorMessages['licenseBackFileSize'] . "</span>";
        $licenseBackInputClass = "error_input";
    }
}

if (array_key_exists("insuranceFileType", $pageClient->ErrorMessages)) {
    $insuranceFileTypeError = "<span class=\"error_message\" id=\"insuranceTypeError\" style=\"text-align: center; display: block;\">" . $pageClient->ErrorMessages['insuranceFileType'] . "</span>";
    $insuranceInputClass = "error_input";
}
if (array_key_exists("insuranceFileSize", $pageClient->ErrorMessages)) {
    $insuranceFileSizeError = "<span class=\"error_message\" id=\"insuranceFileSizeError\" style=\"text-align: center; display: block;\">" . $pageClient->ErrorMessages['insuranceFileSize'] . "</span>";
    $insuranceInputClass = "error_input";
}

$idCardsInfo = EntryOrderDAO::getIdCardsInfo($pageClient->OrderId);
$licenseFrontFileName = "";
$licenseBackFileName = "";
$insuranceFileName = "";
$licenseFrontFilePreview = "";
$licenseBackFilePreview = "";
$insuranceFilePreview = "";

$licenseFrontFile = "";
$licenseBackFile = "";
$insuranceFile = "";
$licenseFrontInput = "";
$licenseBackInput = "";
$insuranceInput = "";


$filePath = IPatientConfig::FilePath;

if (count($idCardsInfo) > 0) {

    $licenseFrontFileName = $idCardsInfo[0]['licenseFrontFileName'];
    if (file_exists($filePath . $licenseFrontFileName)) {
        $licenseFrontFile = "data:" . mime_content_type($filePath . $licenseFrontFileName) . ";base64," . base64_encode(file_get_contents($filePath . $licenseFrontFileName));
        $licenseFrontInput = "<input type='hidden' id='licenseFrontUrl' name='licenseFrontUrl' value='$licenseFrontFile' />";
        $licenseFrontFilePreview = "<img src='$licenseFrontFileName' id='licenseFrontFilePreview' alt='Image Preview' style='height: 50px' />";
    }

    $licenseBackFileName = $idCardsInfo[0]['licenseBackFileName'];
    if (file_exists($filePath . $licenseBackFileName)) {
        $licenseBackFile = "data:" . mime_content_type($filePath . $licenseBackFileName) . ";base64," . base64_encode(file_get_contents($filePath . $licenseBackFileName));
        $licenseBackInput = "<input type='hidden' id='licenseBackUrl' name='licenseBackUrl' value='$licenseBackFile' />";
        $licenseBackFilePreview = "<img src='$licenseBackFileName' id='licenseBackFilePreview' alt='Image Preview' style='height: 50px' />";
    }



    if ($idCardsInfo[0]['insuranceFileName'] != null) {
        $insuranceFileName = $idCardsInfo[0]['insuranceFileName'];
        if (file_exists($filePath . $insuranceFileName)) {
            $insuranceFilePreview = "<img src='$insuranceFileName' id='insuranceFilePreview' alt='Image Preview' style='height: 50px' />";
            $insuranceFile = "data:" . mime_content_type($filePath . $insuranceFileName) . ";base64," . base64_encode(file_get_contents($filePath . $insuranceFileName));
            $insuranceInput = "<input type='hidden' id='insuranceUrl' name='insuranceUrl' value='$insuranceFile' />";
        }
    }

}

?>

<main role="main" class="flex-shrink-0">
    <div class="container table-responsive">
        <div class="row">
            <div class="col">


                <form action="indexb.php" method="post" name="frmUpload" id="frmUpload" enctype="multipart/form-data">
                    <h5>Upload an image of your Drivers License or Identification</h5>
                    <div class="row pt-1 mb-4" style="background: #f4f4f4;">
                        <div class="col-6 p-1">
                            <div class="inputUpload" id="licenseFrontGroup">
                                <?php echo $licenseFrontFilePreview ?>
                                <a href="javascript:void(0)" class="filebutton <?php echo $licenseFrontInputClass ?>" name="licenseFrontFile" id="licenseFrontFile">
                                    <img class="icon" src="<?php echo IPatientConfig::Directory ?>/images/svg/cloud-upload.svg" alt="upload" /><br/></a>
                                <input type="file" name="licenseFrontFileInput" id="licenseFrontFileInput" />
                                <?php
                                echo $licenseFrontError;
                                echo $licenseFrontFileSizeError;
                                echo $licenseFrontFileTypeError;
                                ?>
                            </div>
                        </div>
                        <div class="col-6 p-1">
                            <div class="inputUpload" id="licenseBackGroup">
                                <?php echo $licenseBackFilePreview ?>
                                <a href="javascript:void(0)" class="filebutton <?php echo $licenseBackInputClass ?>" name="licenseBackFile" id="licenseBackFile">
                                    <img class="icon" src="<?php echo IPatientConfig::Directory ?>/images/svg/cloud-upload.svg" alt="upload" /><br/></a>
                                <input type="file" name="licenseBackFileInput" id="licenseBackFileInput" />
                                <?php
                                echo $licenseBackError;
                                echo $licenseBackFileSizeError;
                                echo $licenseBackFileTypeError;
                                ?>
                            </div>
                        </div>
                    </div>

                    <h5>Upload an image of your Insurance Card</h5>
                    <div class="row pt-1" style="background: #f4f4f4;">
                        <div class="col-6 offset-md-3 p-1">
                            <div class="inputUpload" id="insuranceGroup">
                                <?php echo $insuranceFilePreview ?>
                                <a href="javascript:void(0)" class="filebutton <?php echo $insuranceInputClass ?>" name="insuranceFile" id="insuranceFile">
                                    <img class="icon" src="<?php echo IPatientConfig::Directory ?>/images/svg/cloud-upload.svg" alt="upload" /><br/></a>
                                <input type="file" name="insuranceFileInput" id="insuranceFileInput" />
                                <?php
                                echo $insuranceFileSizeError;
                                echo $insuranceFileTypeError;
                                ?>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col p-1">
                            <p>Accepted File Formats: GIF, JPG, PNG. Max file size 500KB.</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col p-1">
                        <p><b>By clicking Save, I agree that these image files will be the electronic representation of my self identification and insurance identification
                                for all purposes when I (or my agent) use them on documents, including legally binding contracts - just the same as physical identification and insurance identification cards.</b></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col pt-1 pl-1">
                            <button class="btn btn-lg btn-danger btn-block" id="btnCreate">Save</button>

                        </div>
                        <div class="col pt-1 pl-1">
                            <a href="<?php echo IPatientConfig::Directory . "/requisition"; ?>" id="btnDelete" class="btn btn-lg btn-danger btn-block">Cancel</a>
                        </div>
                    </div>
                    <input type="hidden" name="action" value="1" />
                    <?php
                    echo $licenseFrontInput;
                    echo $licenseBackInput;
                    echo $insuranceInput;
                    ?>
                </form>

            </div>

        </div>

    </div>
</main>

<?php
$pageClient->endPagePrint();
