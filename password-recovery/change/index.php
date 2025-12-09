<?php
/**
 * Created by PhpStorm.
 * User: Edd
 * Date: 4/7/2020
 * Time: 2:57 PM
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'Utility/Auth.php';

if (!isset($_SESSION['e']) || !isset($_SESSION['vc']) || !isset($_SESSION['y']) || !isset($_SESSION['z']) || !isset($_SESSION['valid'])
    || empty($_SESSION['e']) || empty($_SESSION['vc']) || empty($_SESSION['y']) || empty($_SESSION['z']) || $_SESSION['valid'] != 1) {
    // error
    header("Location: /patients/login/?err=1");
    Auth::destroySession();
    die();
}

require_once 'DOS/Proxy.php';

$proxy = new Proxy(array(
    "Key" => $_SESSION['y'],
    "InitVector" => $_SESSION['z'],
    "EncData" => array(
        "email" => $_SESSION['e'],
        "verificationCode" => $_SESSION['vc']
    )
));
$proxy->decrypt();
$rawData = $proxy->getRawData();
$email = $rawData['email'];
$verificationCode = $rawData['verificationCode'];


require_once 'Utility/IPatientConfig.php';
$labName = IPatientConfig::LabName;
$currYear = date("Y");

$dteNow = new DateTime("now", new DateTimeZone("EDT"));
$currDateTime = $dteNow->format("Y-m-d H:i:s");

$inputErrorMessages = "";
if (isset($_SESSION['errMsg']) && is_array($_SESSION['errMsg']) && count($_SESSION['errMsg']) > 0) {
    $errMsg = $_SESSION['errMsg'];
    $inputErrorMessages = "<ul class='list-group' id='inputErrorMessages' name='inputErrorMessages'>";
    foreach ($errMsg as $key => $msg) {
        $inputErrorMessages .= "<li class='list-group-item'>$msg</li>";
    }
    $inputErrorMessages .= "</ul>";
    unset($_SESSION['errMsg']);
}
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
    <!-- Custom styles for this template -->
    <link href="css/change.css" rel="stylesheet">
</head>
<body class="text-center d-flex flex-column h-100">

<div class="container text-center d-flex h-100">
    <div class="row justify-content-end align-self-center" style="margin: 0 auto;">
        <div class="col-12">
            <h4 class="h4 mb-3 font-weight-normal">Create a password</h4>
            <p>Choose a password that's hard to guess and unique to this account</p>
            <form class="form-password" action="indexb.php" method="post">
                <input type="hidden" name="email" id="email" value="<?php echo $_SESSION['e'] ?>" />
                <input type="hidden" name="vc" id="vc" value="<?php echo $_SESSION['vc'] ?>" />
                <input type="hidden" name="y" id="y" value="<?php echo $_SESSION['y'] ?>" />
                <input type="hidden" name="z" id="z" value="<?php echo $_SESSION['z'] ?>" />
                <input type="hidden" name="httpHost" id="" value="<?php echo $_SERVER['HTTP_HOST'] ?>" />
                <input type="hidden" name="requestUri" id="" value="<?php echo $_SERVER['PHP_SELF'] ?>" />
                <input type="hidden" name="currDatetime" id="currDatetime" value="<?php echo $currDateTime ?>" />
                <input type="hidden" name="d" id="d" value="<?php echo $_SESSION['d'] ?>" />

                <div class="form-group">
                    <div class="form-row">
                        <div class="col">
                            <label for="inputPassword1" class="sr-only">Password</label>
                            <input type="password" id="inputPassword1" name="inputPassword1" class="form-control" placeholder="Password" required>
                        </div>
                        <div class="col">
                            <label for="inputPassword2" class="sr-only">Confirm Password</label>
                            <input type="password" id="inputPassword2" name="inputPassword2" class="form-control" placeholder="Confirm Password" required>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <button class="btn btn-lg btn-danger btn-block" type="submit" name="btnSubmit" value="1">Save</button>
                </div>
            </form>

        </div>
        <div class="col-12">
            <a href="/patients/login/">Return to login</a>
        </div>
    </div>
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

<footer class="footer mt-auto text-center">
    <div class="container">
        <span class="text-muted">Powered by Computer Service &amp; Support Laboratory Systems, Inc. <img class="mb-4" id="csslisLogo" src="/patients/images/frame32.gif" alt="" width="32" height="32"> &copy; <?php echo $currYear ?></span>
    </div>
</footer>
<?php echo $inputErrorMessages ?>
<script type="text/javascript" src="/outreach/js/jquery-2.1.0.min.js"></script>
<script type="text/javascript" src="/patients/js/bootstrap.js"></script>
<script type="text/javascript" src="js/change.js"></script>
</body>
</html>

