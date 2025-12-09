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
    "inputRecordLocator" => "",
    "inputFirstName" => "",
    "inputLastName" => "",
    "inputDob" => "",
    "inputEmail1" => "",
    "inputEmail2" => "",
    "acceptEmail" => false,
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

$currYear = date("Y");
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <!--<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">-->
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

    <link href="/outreach/css/css3.css" rel="stylesheet">

    <meta name="msapplication-config" content="/patients/images/favicons/browserconfig.xml">
    <meta name="theme-color" content="#563d7c">

    <meta name="robots" content="noindex, nofollow">


    <!-- Custom styles for this template -->
    <link href="/patients/css/styles.css" rel="stylesheet">
    <link href="css/register.css" rel="stylesheet">
    <link href="/outreach/css/datepicker.css" rel="stylesheet">
</head>
<body class="text-center gradient-aventus">
<div class="container">
    <div class="row">
        <div class="col">
            <img class="mb-1" src="/patients/images/<?php echo IPatientConfig::Logo ?>" alt="" width="<?php echo IPatientConfig::LogoWidth ?>" height="<?php echo IPatientConfig::LogoHeight ?>">
            <h5 class="h5 mb-3 font-weight-normal"><?php echo $labName . " " . IPatientConfig::RegisterPageTitle ?> Registration</h5>
            <h4 class="h4 mb-3 font-weight-normal">Please fill in the form below to submit your lab test results</h4>
        </div>
    </div>

    <form class="form-signin" action="indexb.php" method="post">
        <div class="form-group">
            <label for="inputRecordLocator" class="sr-only">Patient ID</label>
            <input type="text" id="inputRecordLocator" name="inputRecordLocator" class="form-control" placeholder="Patient ID" value="<?php echo $inputFields['inputRecordLocator'] ?>" required autofocus>
        </div>

        <div class="form-group">
            <label for="inputFirstName" class="sr-only">First Name</label>
            <input type="text" id="inputFirstName" name="inputFirstName" class="form-control" placeholder="First Name" value="<?php echo $inputFields['inputFirstName'] ?>" required autofocus>
        </div>

        <div class="form-group">
            <label for="inputLastName" class="sr-only">Last Name</label>
            <input type="text" id="inputLastName" name="inputLastName" class="form-control" placeholder="Last Name" value="<?php echo $inputFields['inputLastName'] ?>" required>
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
                    <label for="inputEmail1" class="sr-only">Email Address</label>
                    <input type="email" id="inputEmail1" name="inputEmail1" class="form-control" placeholder="Email Address" value="<?php echo $inputFields['inputEmail1'] ?>" required>
                </div>
                <div class="col">
                    <label for="inputEmail2" class="sr-only">Confirm Email Address</label>
                    <input type="email" id="inputEmail2" name="inputEmail2" class="form-control" placeholder="Confirm Email Address" value="<?php echo $inputFields['inputEmail2'] ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="col">
                    <p style="font-weight: bold; font-size: .8rem; margin-bottom: 0;">Verification step must be completed in email sent to the provided address before accessing your account</p>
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
                    <label for="inputPassword2" class="sr-only">Confirm Password</label>
                    <input type="password" id="inputPassword2" name="inputPassword2" class="form-control" placeholder="Confirm Password" value="<?php echo $inputFields['inputPassword2'] ?>" required>
                </div>
            </div>
        </div>

        <div class="form-group">
            <!--<a href="javascript:void(0)" id="acceptNotificationQuestion"><i class="fas fa-question-circle"></i></a>-->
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



        <button class="btn btn-lg btn-danger btn-block" type="submit" name="btnSubmit" value="1">Create Account</button>

        <div class="row mt-3 pl-4 pr-4">
            <div class="col-5-5 loginSignupSeparator"></div>
            <div class="col-0-5 p-0">
                <span id="textInSeparator">or</span>
            </div>
            <div class="col-5-5 loginSignupSeparator"></div>
        </div>
        <div class="row">
            <div class="col pl-4 pr-4">
                <a href="/patients/login/" class="btn btn-lg btn-secondary">Log In to your Account</a>
            </div>
        </div>
    </form>

    <footer class="footer mt-4 text-center">
        <div class="container">
            <span class="text-muted">Powered by Computer Service &amp; Support Laboratory Systems, Inc. <img class="mb-1" id="csslisLogo" src="/patients/images/frame32.gif" alt="" width="32" height="32"> &copy; <?php echo $currYear ?></span>
        </div>
    </footer>

</div>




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

<?php echo $inputErrorMessages ?>
<script type="text/javascript" src="/outreach/js/jquery-2.1.0.min.js"></script>
<script type="text/javascript" src="/patients/js/bootstrap.js"></script>
<!--<script type="text/javascript" src="/outreach/js/velocity.min.js"></script>
<script type="text/javascript" src="/outreach/js/tooltip.js"></script>-->
<script type="text/javascript" src="/outreach/js/datepicker.js"></script>
<script type="text/javascript" src="/outreach/js/datepicker.en.js"></script>
<script type="text/javascript" src="/patients/js/scripts.js"></script>
<script type="text/javascript" src="js/register.js"></script>
</body>
</html>
