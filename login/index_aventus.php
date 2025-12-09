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
$currYear = date("Y");

$errMsg = array();
$inputErrorMessages = "";
$inputFields = array(
    "inputId" => "",
    "inputEmail" => "",
    "inputPassword" => ""
);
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

?>

<!doctype html>
<html lang="en" class="h-100">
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
    <link rel="mask-icon" href="/patients/images/favicons/safari-pinned-tab.svg" color="#563d7c">

    <link href="/patients/css/fontawesome/css/all.css" rel="stylesheet">

    <meta name="msapplication-config" content="/patients/images/favicons/browserconfig.xml">
    <meta name="theme-color" content="#563d7c">

    <meta name="robots" content="noindex, nofollow">

    <link href="/outreach/css/css3.css" rel="stylesheet">

    <link href="/patients/css/styles.css" rel="stylesheet">
    <link href="css/login.css" rel="stylesheet">
</head>
<body class="text-center d-flex flex-column h-100 gradient-aventus">
<div class="container">
    <div class="row mt-3">
        <div class="col">
            <img class="mb-1" src="/patients/images/<?php echo IPatientConfig::Logo ?>" alt="" width="<?php echo IPatientConfig::LogoWidth ?>" height="<?php echo IPatientConfig::LogoHeight ?>">
            <h4 class="h4 mb-3 font-weight-normal">Please login to view your <?php echo IPatientConfig::LoginPageTitle ?></h4>
        </div>
    </div>

    <form class="form-signin" action="indexb.php" method="post">
        <div class="form-group">
            <label for="inputId" class="sr-only">Patient ID</label>
            <input type="text" id="inputId" name="inputId" class="form-control" placeholder="Patient ID" value="<?php echo $inputFields['inputId'] ?>" required autofocus>
        </div>

        <div class="form-group">
            <label for="inputEmail" class="sr-only">Email address</label>
            <input type="email" id="inputEmail" name="inputEmail" class="form-control" placeholder="Email address" value="<?php echo $inputFields['inputEmail'] ?>" required>
        </div>

        <div class="form-group">
            <label for="inputPassword" class="sr-only">Password</label>
            <input type="password" id="inputPassword" name="inputPassword" class="form-control" placeholder="Password" value="<?php echo $inputFields['inputPassword'] ?>" required>
        </div>

        <button class="btn btn-lg btn-danger btn-block" type="submit" name="btnSubmit" value="1">Log In</button>

        <div class="row mt-3">
            <div class="col">
                <a href="/patients/password-recovery/">Having trouble logging in?</a>
            </div>
        </div>
        <div class="row mt-3 pl-4 pr-4">
            <div class="col-5-5 loginSignupSeparator"></div>
            <div class="col-0-5 p-0">
                <span id="textInSeparator">or</span>
            </div>
            <div class="col-5-5 loginSignupSeparator"></div>
        </div>
        <div class="row">
            <div class="col pl-4 pr-4">
                <a href="/patients/register/" class="btn btn-lg btn-secondary">Register for an account</a>
            </div>
        </div>

        <?php echo $inputErrorMessages ?>
    </form>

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

<footer class="footer mt-auto text-center">
    <div class="container">
        <span class="text-muted">Powered by Computer Service &amp; Support Laboratory Systems, Inc. <img class="mb-4" id="csslisLogo" src="/patients/images/frame32.gif" alt="" width="32" height="32"> &copy; <?php echo $currYear ?></span>
    </div>
</footer>

<script type="text/javascript" src="/outreach/js/jquery-2.1.0.min.js"></script>
<script type="text/javascript" src="/patients/js/bootstrap.js"></script>
<script type="text/javascript" src="/patients/js/scripts.js"></script>
<script type="text/javascript" src="js/login.js"></script>
</body>
</html>
