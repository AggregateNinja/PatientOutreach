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

$states = array(
    'AL'=>'Alabama',
    'AK'=>'Alaska',
    //'AS'=>'American Samoa',
    'AZ'=>'Arizona',
    'AR'=>'Arkansas',
    'CA'=>'California',
    'CO'=>'Colorado',
    'CT'=>'Connecticut',
    'DE'=>'Delaware',
    //'DC'=>'District of Columbia',
    //'FM'=>'Federated States of Micronesia',
    'FL'=>'Florida',
    'GA'=>'Georgia',
    //'GU'=>'Guam GU',
    'HI'=>'Hawaii',
    'ID'=>'Idaho',
    'IL'=>'Illinois',
    'IN'=>'Indiana',
    'IA'=>'Iowa',
    'KS'=>'Kansas',
    'KY'=>'Kentucky',
    'LA'=>'Louisiana',
    'ME'=>'Maine',
    //'MH'=>'Marshall Islands',
    'MD'=>'Maryland',
    'MA'=>'Massachusetts',
    'MI'=>'Michigan',
    'MN'=>'Minnesota',
    'MS'=>'Mississippi',
    'MO'=>'Missouri',
    'MT'=>'Montana',
    'NE'=>'Nebraska',
    'NV'=>'Nevada',
    'NH'=>'New Hampshire',
    'NJ'=>'New Jersey',
    'NM'=>'New Mexico',
    'NY'=>'New York',
    'NC'=>'North Carolina',
    'ND'=>'North Dakota',
    //'MP'=>'Northern Marina Islands',
    'OH'=>'Ohio',
    'OK'=>'Oklahoma',
    'OR'=>'Oregon',
    //'PW'=>'Palau',
    'PA'=>'Pennsylvania',
    //'PR'=>'Puerto Rico',
    'RI'=>'Rhode Island',
    'SC'=>'South Carolina',
    'SD'=>'South Dakota',
    'TN'=>'Tennessee',
    'TX'=>'Texas',
    'UT'=>'Utah',
    'VT'=>'Vermont',
    //'VI'=>'Virgin Islands',
    'VA'=>'Virginia',
    'WA'=>'Washington',
    'WV'=>'West Virginia',
    'WI'=>'Wisconsin',
    'WY'=>'Wyoming'
);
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
    <link rel="mask-icon" href="/patients/images/favicons/safari-pinned-tab.svg" color="#563d7c">

    <link href="/patients/css/fontawesome/css/all.css" rel="stylesheet">

    <meta name="msapplication-config" content="/patients/images/favicons/browserconfig.xml">
    <meta name="theme-color" content="#563d7c">

    <meta name="robots" content="noindex, nofollow">


    <!-- Custom styles for this template -->
    <link href="css/register.css" rel="stylesheet">
    <link href="/outreach/css/datepicker.css" rel="stylesheet">
</head>
<body class="text-center">

<form class="form-signin" action="indexb.php" method="post">
    <img class="mb-4" src="/patients/images/cardioLogo.png" alt="" width="305" height="49">
    <h4 class="h4 mb-3 font-weight-normal">Please fill in the form below to submit your lab test request</h4>

    <div class="form-group">
        <label for="inputFirstName" class="sr-only">First name</label>
        <input type="text" id="inputFirstName" name="inputFirstName" class="form-control" placeholder="First name" value="<?php echo $inputFields['inputFirstName'] ?>" required autofocus>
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
            <input class="form-check-input" type="radio" name="acceptEmail" id="acceptEmailYes" value="1" checked>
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
            <div class="col">
                <label for="inputPassword1" class="sr-only">Password</label>
                <input type="password" id="inputPassword1" name="inputPassword1" class="form-control" placeholder="Password" value="<?php echo $inputFields['inputPassword1'] ?>" required>
            </div>
            <div class="col">
                <label for="inputPassword2" class="sr-only">Retype password</label>
                <input type="password" id="inputPassword2" name="inputPassword2" class="form-control" placeholder="Retype password" value="<?php echo $inputFields['inputPassword2'] ?>" required>
            </div>
        </div>
    </div>


    <div class="form-row">
        <div class="col-7">
            <p class="text-left"><strong>Clinical Information (Check all that apply)</strong></p>
        </div>
        <div class="col">
            <p class="text-center"><strong>YES</strong></p>
        </div>
        <div class="col">
            <p class="text-center"><strong>NO</strong></p>
        </div>
        <div class="col">
            <p class="text-center"><strong>UNKNOWN</strong></p>
        </div>
    </div>
    <div class="form-row">
        <div class="col-7">
            <p class="text-left">Contact with another lab-confirmed COVID-19 case/patient?</p>
        </div>
        <div class="col">
            <input class="form-check-input" type="radio" name="contactedInfected" id="contactedInfectedYes" value="1">
        </div>
        <div class="col">
            <input class="form-check-input" type="radio" name="contactedInfected" id="contactedInfectedNo" value="0">
        </div>
        <div class="col">
            <input class="form-check-input" type="radio" name="contactedInfected" id="contactedInfectedUnknown" value="2">
        </div>
    </div>
    <div class="form-row">
        <div class="col-7">
            <p class="text-left">FEVER >100.4F (38C)</p>
        </div>
        <div class="col">
            <input class="form-check-input" type="radio" name="fever" id="feverYes" value="1">
        </div>
        <div class="col">
            <input class="form-check-input" type="radio" name="fever" id="feverNo" value="0">
        </div>
        <div class="col">
            <input class="form-check-input" type="radio" name="fever" id="feverUnknown" value="2">
        </div>
    </div>
    <div class="form-row">
        <div class="col-7">
            <p class="text-left">SUBJECTIVE FEVER (FELT FEVERISH)</p>
        </div>
        <div class="col">
            <input class="form-check-input" type="radio" name="subjectiveFever" id="subjectiveFeverYes" value="1">
        </div>
        <div class="col">
            <input class="form-check-input" type="radio" name="subjectiveFever" id="subjectiveFeverNo" value="0">
        </div>
        <div class="col">
            <input class="form-check-input" type="radio" name="subjectiveFever" id="subjectiveFeverUnknown" value="2">
        </div>
    </div>
    <div class="form-row">
        <div class="col-7">
            <p class="text-left">CHILLS</p>
        </div>
        <div class="col">
            <input class="form-check-input" type="radio" name="chills" id="chillsYes" value="1">
        </div>
        <div class="col">
            <input class="form-check-input" type="radio" name="chills" id="chillsNo" value="0">
        </div>
        <div class="col">
            <input class="form-check-input" type="radio" name="chills" id="chillsUnknown" value="2">
        </div>
    </div>
    <div class="form-row">
        <div class="col-7">
            <p class="text-left">MUSCLE ACHES (MYALGIA)</p>
        </div>
        <div class="col">
            <input class="form-check-input" type="radio" name="muscleAches" id="muscleAchesYes" value="1">
        </div>
        <div class="col">
            <input class="form-check-input" type="radio" name="muscleAches" id="muscleAchesNo" value="0">
        </div>
        <div class="col">
            <input class="form-check-input" type="radio" name="muscleAches" id="muscleAchesUnknown" value="2">
        </div>
    </div>
    <div class="form-row">
        <div class="col-7">
            <p class="text-left">RUNNY NOSE</p>
        </div>
        <div class="col">
            <input class="form-check-input" type="radio" name="runnyNose" id="runnyNoseYes" value="1">
        </div>
        <div class="col">
            <input class="form-check-input" type="radio" name="runnyNose" id="runnyNoseNo" value="0">
        </div>
        <div class="col">
            <input class="form-check-input" type="radio" name="runnyNose" id="runnyNoseUnknown" value="2">
        </div>
    </div>
    <div class="form-row">
        <div class="col-7">
            <p class="text-left">SORE THROAT</p>
        </div>
        <div class="col">
            <input class="form-check-input" type="radio" name="soreThroat" id="soreThroatYes" value="1">
        </div>
        <div class="col">
            <input class="form-check-input" type="radio" name="soreThroat" id="soreThroatNo" value="0">
        </div>
        <div class="col">
            <input class="form-check-input" type="radio" name="soreThroat" id="soreThroatUnknown" value="2">
        </div>
    </div>
    <div class="form-row">
        <div class="col-7">
            <p class="text-left">COUGH</p>
        </div>
        <div class="col">
            <input class="form-check-input" type="radio" name="cough" id="coughYes" value="1">
        </div>
        <div class="col">
            <input class="form-check-input" type="radio" name="cough" id="coughNo" value="0">
        </div>
        <div class="col">
            <input class="form-check-input" type="radio" name="cough" id="coughUnknown" value="2">
        </div>
    </div>
    <div class="form-row">
        <div class="col-7">
            <p class="text-left">SHORTNESS OF BREATH</p>
        </div>
        <div class="col">
            <input class="form-check-input" type="radio" name="shortnessOfBreath" id="shortnessOfBreathYes" value="1">
        </div>
        <div class="col">
            <input class="form-check-input" type="radio" name="shortnessOfBreath" id="shortnessOfBreathNo" value="0">
        </div>
        <div class="col">
            <input class="form-check-input" type="radio" name="shortnessOfBreath" id="shortnessOfBreathUnknown" value="2">
        </div>
    </div>
    <div class="form-row">
        <div class="col-7">
            <p class="text-left">NAUSEA / VOMITING</p>
        </div>
        <div class="col">
            <input class="form-check-input" type="radio" name="nausea" id="nauseaYes" value="1">
        </div>
        <div class="col">
            <input class="form-check-input" type="radio" name="nausea" id="nauseaNo" value="0">
        </div>
        <div class="col">
            <input class="form-check-input" type="radio" name="nausea" id="nauseaUnknown" value="2">
        </div>
    </div>
    <div class="form-row">
        <div class="col-7">
            <p class="text-left">HEADACHE</p>
        </div>
        <div class="col">
            <input class="form-check-input" type="radio" name="headache" id="headacheYes" value="1">
        </div>
        <div class="col">
            <input class="form-check-input" type="radio" name="headache" id="headacheNo" value="0">
        </div>
        <div class="col">
            <input class="form-check-input" type="radio" name="headache" id="headacheUnknown" value="2">
        </div>
    </div>
    <div class="form-row">
        <div class="col-7">
            <p class="text-left">ABDOMINAL PAIN</p>
        </div>
        <div class="col">
            <input class="form-check-input" type="radio" name="abdominalPain" id="abdominalPainYes" value="1">
        </div>
        <div class="col">
            <input class="form-check-input" type="radio" name="abdominalPain" id="abdominalPainNo" value="0">
        </div>
        <div class="col">
            <input class="form-check-input" type="radio" name="abdominalPain" id="abdominalPainUnknown" value="2">
        </div>
    </div>
    <div class="form-row">
        <div class="col-7">
            <p class="text-left">DIARRHEA</p>
        </div>
        <div class="col">
            <input class="form-check-input" type="radio" name="diarrhea" id="diarrheaYes" value="1">
        </div>
        <div class="col">
            <input class="form-check-input" type="radio" name="diarrhea" id="diarrheaNo" value="0">
        </div>
        <div class="col">
            <input class="form-check-input" type="radio" name="diarrhea" id="diarrheaUnknown" value="2">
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

    <p class="mb-3 font-weight-normal"><a href="/patients/login/">Click here</a> if you have already registered and confirmed your account</p>
    <button class="btn btn-lg btn-danger btn-block" type="submit" name="btnSubmit" value="1">Submit</button>

    <p class="mt-3 mb-0 text-muted">
        Powered by Computer Service &amp; Support Laboratory Systems, Inc. <img class="mb-4" id="csslisLogo" src="/patients/images/frame32.gif" alt="" width="32" height="32"> &copy; <?php echo $currYear ?>
    </p>
</form>
<?php echo $inputErrorMessages ?>
<script type="text/javascript" src="/outreach/js/jquery-2.1.0.min.js"></script>
<script type="text/javascript" src="/patients/js/bootstrap.js"></script>
<script type="text/javascript" src="/outreach/js/datepicker.js"></script>
<script type="text/javascript" src="/outreach/js/datepicker.en.js"></script>
<script type="text/javascript" src="js/register.js"></script>
</body>
</html>
