<?php
/**
 * Created by PhpStorm.
 * User: Edd
 * Date: 5/16/2024
 * Time: 10:16 AM
 */

//$verificationCode = "";
//$arNo = "";
//if (array_key_exists("verificationCode", $_GET) && isset($_GET['verificationCode'])) {
//    $verificationCode = $_GET['verificationCode'];
//}
//if (array_key_exists("id", $_GET) && isset($_GET['id'])) {
//    $arNo = $_GET['id'];
//}

require_once 'Utility/IPatientConfig.php';
$labName = IPatientConfig::LabName;
$currYear = date("Y");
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
    <title>Patient Payment</title>

    <!-- Bootstrap core CSS -->
    <link href="/patients/css/bootstrap.css" rel="stylesheet" crossorigin="anonymous">

    <!-- Favicons -->
    <link rel="apple-touch-icon" href="/patients/images/favicons/apple-touch-icon.png" sizes="180x180">
    <link rel="icon" href="/patients/images/frame32.gif" sizes="32x32" type="image/gif">
    <link rel="icon" href="/patients/images/frame16.gif" sizes="16x16" type="image/gif">
    <link rel="manifest" href="/patients/images/favicons/manifest.json">
    <link rel="mask-icon" href="/patients/images/favicons/safari-pinned-tab.svg" color="#563d7c">
    <meta name="msapplication-config" content="/patients/images/favicons/browserconfig.xml">
    <meta name="theme-color" content="#563d7c">

    <meta name="robots" content="noindex, nofollow">


    <!-- Custom styles for this template -->
    <link href="/patients/css/nav.css" rel="stylesheet">
    <link href="css/failure.css" rel="stylesheet">
</head>
<body class="text-center d-flex flex-column h-100">
<header class="navbar navbar-expand navbar-dark flex-column flex-md-row bd-navbar">
    <nav class="navbar navbar-expand-md navbar-dark bg-danger mb-4">
        <a class="navbar-brand" href="#" style="margin-left: 10px">Payment Failed</a>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item">

                </li>
            </ul>
        </div>
    </nav>
</header>


<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h4 class="h4 mb-3 font-weight-normal">Your payment to <?php echo $labName ?> was rejected.</h4>
            <h5 class="h5 mb-3 font-weight-normal">Please try submitting your payment method again.</h5>
            <a class="btn btn-danger" href="#">Return to payment portal</a>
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
<script type="text/javascript" src="js/failure.js"></script>
</body>
</html>
