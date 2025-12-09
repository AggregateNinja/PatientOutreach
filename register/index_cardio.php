<?php
/**
 * Created by PhpStorm.
 * User: Edd
 * Date: 3/16/2020
 * Time: 10:28 AM
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'Utility/IPatientConfig.php';
$labName = IPatientConfig::LabName;

$inputFields = array(
    "inputFirstName" => "",
    "inputLastName" => "",
    "inputPhoneNumber" => "",
    "inputDob" => "",
    "inputEmail1" => "",
    "inputEmail2" => "",
    "acceptEmail" => false,
    "inputAddress1" => "",
    "inputAddress2" => "",
    "inputCity" => "",
    "inputState" => "",
    "inputZip" => "",
    "inputPhysician" => "",
    "inputPassword1" => "",
    "inputPassword2" => ""
);
$errMsg = array();
$inputErrorMessages = "";
$key = "";
$iv = "";
if (array_key_exists("y", $_SESSION)) {
    $key = $_SESSION['y'];
    unset($_SESSION['y']);
}
if (array_key_exists("z",$_SESSION)) {
    $iv = $_SESSION['z'];
    unset($_SESSION['z']);
}
if (array_key_exists("inputFields", $_SESSION) && is_array($_SESSION['inputFields']) && count($_SESSION['inputFields']) > 0) {
    require_once 'DOS/Proxy.php';
    $proxy = new Proxy(array(
        "Key" => $key,
        "InitVector" => $iv,
        "EncData" => $_SESSION['inputFields']
    ));
    $proxy->decrypt();
    $inputFields = $proxy->getRawData();

    unset($_SESSION['inputFields']);
}
if (array_key_exists("errMsg", $_SESSION) && is_array($_SESSION['errMsg']) && count($_SESSION['errMsg']) > 0) {
    $errMsg = $_SESSION['errMsg'];

    $inputErrorMessages = "<ul class='list-group' id='inputErrorMessages' name='inputErrorMessages'>";
    foreach ($errMsg as $key => $msg) {
        $inputErrorMessages .= "<li class='list-group-item'>$msg</li>";
    }
    $inputErrorMessages .= "</ul>";
}
$_SESSION = array();
unset($_SESSION);


$states = IPatientConfig::States;

$options = "<option selected>Select a state</option>";
foreach ($states as $stateAbbr => $stateName) {
    $selected = "";
    if ($inputFields['inputState'] == $stateAbbr) {
        $selected = "selected";
    }
    $options .= "<option value='$stateAbbr' $selected>$stateName</option>";
}

$currYear = date("Y");

?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="Computer Service and Support">
    <META HTTP-EQUIV="CACHE-CONTROL" CONTENT="NO-CACHE">
    <META HTTP-EQUIV="EXPIRES" CONTENT="Mon, 22 Jul 2002 11:12:01 GMT">
    <title><?php echo $labName ?></title>

    <!-- Bootstrap core CSS -->
    <link href="/patients/css/bootstrap.css" rel="stylesheet" crossorigin="anonymous">

    <!-- Favicons -->
    <link rel="apple-touch-icon" href="/patients/images/favicons/apple-touch-icon.png" sizes="180x180">
    <link rel="icon" href="/patients/images/frame32.gif" sizes="32x32" type="image/gif">
    <link rel="icon" href="/patients/images/frame16.gif" sizes="16x16" type="image/gif">
    <link rel="manifest" href="/patients/images/favicons/manifest.json">
    <link rel="mask-icon" href="/patients/images/favicons/safari-pinned-tab.svg" color="#dc3545">
    <link href="/patients/css/fontawesome/css/all.css" rel="stylesheet">

    <meta name="msapplication-config" content="/patients/images/favicons/browserconfig.xml">
    <meta name="theme-color" content="#dc3545">
    <meta name="robots" content="noindex, nofollow">

    <link href="/patients/css/styles.css" rel="stylesheet">
    <link href="css/register.css" rel="stylesheet">
    <link href="/outreach/css/datepicker.css" rel="stylesheet">
</head>
<body class="text-center pt-0">

<form class="form-signin" action="indexb.php" method="post">
    <img class="mb-2" src="/patients/images/<?php echo IPatientConfig::Logo ?>" alt="" width="<?php echo IPatientConfig::LogoWidth ?>" height="<?php echo IPatientConfig::LogoHeight ?>">

    <div class="row mb-2">
        <div class="col pl-4 pr-4 small text-left">
            In compliance with the Families First Coronavirus Response Act and Coronavirus Aid, Relief and Economic
            Security Act, the cash price for this test is $119.00.
        </div>
    </div>
    <div class="row mb-2">
        <div class="col pl-4 pr-4 small">
            <div class="text-left mb-1">
                <?php echo $labName ?> is a private commercial lab service. Right now <b>WE DO NOT ACCEPT MEDICARE, MEDICAID, OR OTHER GOVERNMENT OR PRIVATE INSURANCES.</b>
                If you are a beneficiary of one of these programs you can seek services at other
                locations that may provide services free of charge. To see a list of locations, please click the link below.
            </div>
            <a href="https://cardiopath.luminatehealth.com" class="btn btn-lg btn-secondary" target="_blank">Results</a>
        </div>
    </div>
    <div class="row mb-2">
        <div class="col pl-4 pr-4 small text-left">
            The novel coronavirus disease (COVID-19) is a new virus of global health significance caused by infection of severe
            acute respiratory syndrome coronavirus 2 (SARS- CoV-2). On March 11, 2020, the World Health Organization (WHO) declared
            COVID-19 a global pandemic.
        </div>
    </div>
    <div class="row mb-2">
        <div class="col pl-4 pr-4 small text-left">
            <h4 class="font-weight-normal mb-0">TRANSMISSION AND SYMPTOMS</h4>
            According to the U.S. Centers for Disease Control and Prevention (CDC), COVID-19 is thought to spread from person to
            person in close contact through respiratory droplets. It is also possible that a person can catch COVID-19 by touching
            a surface or object that has the virus on it.
        </div>
    </div>
    <div class="row mb-2">
        <div class="col pl-4 pr-4 small text-left">
            The CDC reports that the following symptoms may appear 2-14 days after exposure:
            <ul class="text-left ml-2 mb-0">
                <li>Fever</li>
                <li>Cough</li>
                <li>Shortness of breath</li>
            </ul>
        </div>
    </div>
    <div class="row mb-2">
        <div class="col pl-4 pr-4 small text-left">
            <h4 class="font-weight-normal mb-0">DIAGNOSTIC TESTING FOR COVID-19</h4>
            <?php echo $labName ?> NAAT Nucleic Acid Amplification Tanique Testing PCR/TMA, giving healthcare providers accurate and
            timely test results to ensure greater access to testing, promote earlier diagnosis and help limit the subsequent spread of infection.
            The test detects the presence of SARS-CoV-2 (COVID19)  and is for use with patients who meet current guidance for
            evaluation of infection with COVID-19. The test has been made available pursuant to the US Food and Drug Administration (FDA)
            Emergency Use Authorization (EUA) for diagnostic testing in CLIA Certified high-complexity laboratories.
        </div>
    </div>
    <div class="row mb-2">
        <div class="col pl-4 pr-4 small text-left">
            <h4 class="font-weight-normal mb-0">TEST INFORMATION</h4>
            <ul class="text-left ml-2 mb-0">
                <li><a href="https://www.fda.gov/media/138098/download" target="_blank" class="font-weight-bold">Patient Fact Sheet</a></li>
                <li><a href="https://www.fda.gov/media/138098/download" target="_blank" class="font-weight-bold">HCP Fact Sheet</a></li>
                <li><a href="https://www.fda.gov/media/138096/download" target="_blank" class="font-weight-bold">IFU</a></li>
                <li><a href="https://www.cdc.gov/coronavirus/2019-ncov/hcp/testing.html" target="_blank" class="font-weight-bold">CDC</a></li>
            </ul>
        </div>
    </div>
    <div class="row mb-2">
        <div class="col pl-4 pr-4 small text-left">
            <h4 class="font-weight-normal mb-0">IMPORTANT NOTICE</h4>
            <div class="text-danger font-weight-bold">No appointment necessary. Please show up for service.</div>
        </div>
    </div>
    <div class="row mb-2">
        <div class="col pl-4 pr-4 small text-left">
            <div class="text-danger font-weight-bold">If you are short of breath or in any distress please go to the closest emergency room or call 911</div>
        </div>
    </div>
    <div class="row mb-2">
        <div class="col pl-4 pr-4 small text-left">
            <h4 class="font-weight-normal mb-0">CONTACT INFORMATION</h4>
            <div class="row">
                <div class="col-2">Address:</div>
                <div class="col-10">1475 W 49<sup>th</sup> Pl, Hialeah, FL 33012</div>
            </div>
            <div class="row">
                <div class="col-2">Phone:</div>
                <div class="col-10">(305) 749-5919</div>
            </div>
            <div class="row">
                <div class="col-2">Hours:</div>
                <div class="col-10">Monday through Friday, 10AM to 3PM<br/>Saturday and Sunday upon availability and request</div>
            </div>
            <div class="row">
                <div class="col-2">Email:</div>
                <div class="col-10">info@CardioPath.com</div>
            </div>
        </div>
    </div>

    <h4 class="mb-3 font-weight-normal">Please fill in the form below to submit your lab test request</h4>
    <div class="form-group">
        <label for="inputFirstName" class="sr-only">First name</label>
        <input type="text" id="inputFirstName" name="inputFirstName" class="form-control" placeholder="First name" value="<?php echo $inputFields['inputFirstName'] ?>" required>
    </div>

    <div class="form-group">
        <label for="inputLastName" class="sr-only">Last name</label>
        <input type="text" id="inputLastName" name="inputLastName" class="form-control" placeholder="Last name" value="<?php echo $inputFields['inputLastName'] ?>" required>
    </div>

    <div class="form-group">
        <label for="inputPhoneNumber" class="sr-only">Phone number</label>
        <input type="tel" id="inputPhoneNumber" name="inputPhoneNumber" class="form-control" placeholder="Phone number" value="<?php echo $inputFields['inputPhoneNumber'] ?>" required>
    </div>

    <div class="form-group">
        <label for="inputDob" class="sr-only">Date of Birth</label>
        <!--<input type="tel" id="inputDob" name="inputDob" class="form-control" placeholder="Date of Birth" value="<?php /*echo $inputFields['inputDob'] */?>" required>-->
        <input type="text" id="inputDob" name="inputDob" class="form-control datepicker-here"
               value="<?php echo $inputFields['inputDob'] ?>"
               data-language="en"
               autocomplete="off"
               placeholder="Date of Birth"
               required>
    </div>

    <div class="form-group">
        <div class="form-row">
            <div class="col">
                <label for="inputEmail1" class="sr-only">Email address</label>
                <input type="email" id="inputEmail1" name="inputEmail1" class="form-control" placeholder="Email address" value="<?php echo $inputFields['inputEmail1'] ?>" required>
            </div>
            <div class="col">
                <label for="inputEmail2" class="sr-only">Retype email address</label>
                <input type="email" id="inputEmail2" name="inputEmail2" class="form-control" placeholder="Retype email address" value="<?php echo $inputFields['inputEmail2'] ?>" required>
            </div>
        </div>
    </div>

    <div class="form-group">
        <a href="javascript:void(0)" id="acceptNotificationQuestion"><i class="fas fa-question-circle"></i></a>
        <label>Accept notification of health information by email (click yes)</label>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="acceptEmail" id="acceptEmailYes" value="1">
            <label class="form-check-label" for="acceptEmailYes">Yes</label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="acceptEmail" id="acceptEmailNo" value="0">
            <label class="form-check-label" for="acceptEmailNo">No</label>
        </div>
    </div>

    <div class="form-group">
        <div class="form-row mb-1">
            <div class="col">
                <label for="inputAddress1" class="sr-only">Address 1</label>
                <input type="text" id="inputAddress1" name="inputAddress1" class="form-control" placeholder="Address 1" value="<?php echo $inputFields['inputAddress1'] ?>" required>
            </div>
            <div class="col">
                <label for="inputAddress2" class="sr-only">Address 2</label>
                <input type="text" id="inputAddress2" name="inputAddress2" class="form-control" placeholder="Address 2" value="<?php echo $inputFields['inputAddress2'] ?>">
            </div>
        </div>
        <div class="form-row">
            <div class="col-6">
                <label for="inputCity" class="sr-only">City</label>
                <input type="text" id="inputCity" name="inputCity" class="form-control" placeholder="City" value="<?php echo $inputFields['inputCity'] ?>" required>
            </div>
            <div class="col">
                <label for="inputState" class="sr-only">State</label>
                <select class="form-control" id="inputState" name="inputState" placeholder="Select a state">
                    <?php echo $options ?>
                </select>
            </div>
            <div class="col">
                <label for="inputZip" class="sr-only">Zip</label>
                <input type="text" id="inputZip" name="inputZip" class="form-control" placeholder="Zip" value="<?php echo $inputFields['inputZip'] ?>">
            </div>
        </div>
    </div>

    <div class="form-group">
        <div class="form-row">
            <div class="col-6">
                <label for="inputRace" class="sr-only">Ethnicity</label>
                <select class="form-control" id="inputEthnicity" name="inputEthnicity" placeholder="Select Ethnicity">
                    <option selected>Select Ethnicity</option>
                    <option value="African American/Black">African American or Black</option>
                    <option value="Asian">Asian</option>
                    <option value="Caucasian">Caucasian</option>
                    <option value="Hispanic/Latino">Hispanic or Latino</option>
                    <option value="Native American">Native American</option>
                    <option value="Other">Other</option>
                    <option value="Pacific Islander">Pacific Islander</option>
                    <option value="Patient Refused">Patient Refused</option>
                    <option value="White">White</option>
                </select>
            </div>
            <div class="col-6">
                <label for="inputEthnicity" class="sr-only">Gender</label>
                <select class="form-control" id="inputGender" name="inputGender" placeholder="Select Gender">
                    <option selected>Select Gender</option>
                    <option value="Female">Female</option>
                    <option value="Male">Male</option>
                    <option value="Unknown">Unknown</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <button class="btn btn-lg btn-danger btn-block" type="submit" name="btnSubmit" value="1">Submit Information</button>

    <p class="mt-3 mb-0 text-muted">
        Powered by Computer Service &amp; Support Laboratory Systems, Inc. <img class="mb-4" id="csslisLogo" src="/patients/images/frame32.gif" alt="" width="32" height="32"> &copy; <?php echo $currYear ?>
    </p>
</form>
<?php echo $inputErrorMessages ?>
<script type="text/javascript" src="/outreach/js/jquery-2.1.0.min.js"></script>
<script type="text/javascript" src="/patients/js/bootstrap.js"></script>
<script type="text/javascript" src="/outreach/js/datepicker.js"></script>
<script type="text/javascript" src="/outreach/js/datepicker.en.js"></script>
<script type="text/javascript" src="/patients/js/scripts.js"></script>
<script type="text/javascript" src="js/register.js"></script>
</body>
</html>
