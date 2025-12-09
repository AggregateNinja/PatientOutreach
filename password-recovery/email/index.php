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

$dteNow = new DateTime("now", new DateTimeZone("EDT"));
$currDateTime = urlencode($dteNow->format("Y-m-d H:i:s"));

if (!isset($_GET['e']) || !isset($_GET['v']) || !isset($_GET['y']) || !isset($_GET['z']) || !isset($_GET['d'])
    || empty($_GET['e']) || empty($_GET['v']) || empty($_GET['y']) || empty($_GET['z']) || empty($_GET['d'])) {
    header("Location: /patients/register/");
    die();
} else {
    require_once 'DOS/Proxy.php';
    $proxy = new Proxy(array(
        "Key" => $_GET['y'],
        "InitVector" => $_GET['z'],
        "EncData" => array(
            "email" => $_GET['e'],
            "verificationCode" => $_GET['v'],
            "dateSent" => $_GET['d']
        )
    ));
    $proxy->decrypt();
    $rawData = $proxy->getRawData();

    $dteEmailSent = new DateTime($rawData['dateSent'], new DateTimeZone("EDT"));

    $interval = $dteEmailSent->diff($dteNow);
    $days = $interval->format('%a');
    $hours = $interval->format('%h');
    $minutes = $interval->format('%i');

    // echo $interval->format('%R%a days %R%H hours %R%I minutes');
    if ($days > 0 || $hours > 6) { // email sent greater than 6 hours ago
        header("Location: /patients/password-recovery/?err=1");
        die();
    }
}



require_once 'Utility/IPatientConfig.php';
$labName = IPatientConfig::LabName;
$currYear = date("Y");


/*Warning
The superglobals $_GET and $_REQUEST are already decoded. Using urldecode() on an element in $_GET or $_REQUEST could have unexpected and dangerous results.*/
/*$proxy = new Proxy(array(
    "Key" => $_GET['y'],
    "InitVector" => $_GET['z'],
    "EncData" => array(
        "email" => $_GET['e'],
        "verificationCode" => $_GET['v']
    )
));
$proxy->decrypt();
$rawData = $proxy->getRawData();

$email = $rawData['email'];
$verificationCode = $rawData['verificationCode'];
$key = $proxy->getKey();
$iv = $proxy->getInitVector();*/

//echo "<pre>"; print_r($_SERVER); echo "</pre>";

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
    <link href="css/email.css" rel="stylesheet">
</head>
<body class="text-center d-flex flex-column h-100">

<div class="container text-center d-flex h-100">
    <div class="row justify-content-end align-self-center" style="margin: 0 auto;">
        <div class="col-12">
            <h4 class="h4 mb-3 font-weight-normal">Type in your code</h4>
            <p>We sent a security code to the email address you provided. You may need to check your junk or spam folder.</p>
            <form class="form-verification-code" action="indexb.php" method="post">
                <input type="hidden" name="email" id="email" value="<?php echo $_GET['e'] ?>" />
                <input type="hidden" name="vc" id="vc" value="<?php echo $_GET['v'] ?>" />
                <input type="hidden" name="y" id="y" value="<?php echo $_GET['y'] ?>" />
                <input type="hidden" name="z" id="z" value="<?php echo $_GET['z'] ?>" />
                <input type="hidden" name="httpHost" id="httpHost" value="<?php echo $_SERVER['HTTP_HOST'] ?>" />
                <input type="hidden" name="requestUri" id="requestUri" value="<?php echo $_SERVER['PHP_SELF'] ?>" />
                <input type="hidden" name="d" id="d" value="<?php echo $_GET['d'] ?>" />

                <div class="form-group">
                    <label for="inputEmail" class="sr-only">Email address</label>
                    <input type="text" id="verificationCode" name="verificationCode" class="form-control" placeholder="Security code" required>
                </div>

                <div class="form-group">
                    <button class="btn btn-lg btn-danger btn-block" type="submit" name="btnSubmit" value="1">Continue</button>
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

<script type="text/javascript" src="/outreach/js/jquery-2.1.0.min.js"></script>
<script type="text/javascript" src="/patients/js/bootstrap.js"></script>
<script type="text/javascript" src="js/email.js"></script>
</body>
</html>
