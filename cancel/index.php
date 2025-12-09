<?php
/**
 * Created by PhpStorm.
 * User: Edd
 * Date: 3/20/2020
 * Time: 10:51 AM
 */

$verificationCode = "";
$arNo = "";
if (array_key_exists("verificationCode", $_GET) && isset($_GET['verificationCode'])) {
    $verificationCode = $_GET['verificationCode'];
}
if (array_key_exists("id", $_GET) && isset($_GET['id'])) {
    $arNo = $_GET['id'];
}

require_once 'Utility/IPatientConfig.php';
$labName = IPatientConfig::LabName;
$currYear = date("Y");
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="Computer Service and Support">
    <title>Cancel Account</title>

    <!-- Bootstrap core CSS -->
    <link href="../css/bootstrap.css" rel="stylesheet" crossorigin="anonymous">

    <!-- Favicons -->
    <link rel="apple-touch-icon" href="../images/favicons/apple-touch-icon.png" sizes="180x180">
    <link rel="icon" href="../images/frame32.gif" sizes="32x32" type="image/gif">
    <link rel="icon" href="../images/frame16.gif" sizes="16x16" type="image/gif">
    <link rel="manifest" href="../images/favicons/manifest.json">
    <link rel="mask-icon" href="../images/favicons/safari-pinned-tab.svg" color="#563d7c">
    <meta name="msapplication-config" content="../images/favicons/browserconfig.xml">
    <meta name="theme-color" content="#563d7c">

    <meta name="robots" content="noindex, nofollow">


    <!-- Custom styles for this template -->
    <link href="/patients/css/nav.css" rel="stylesheet">
    <link href="css/cancel.css" rel="stylesheet">
</head>
<body class="text-center">
<header class="navbar navbar-expand navbar-dark flex-column flex-md-row bd-navbar">
    <nav class="navbar navbar-expand-md navbar-dark bg-danger mb-4">
        <a class="navbar-brand" href="#">Cancel Account</a>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item">

                </li>
            </ul>
        </div>
    </nav>
</header>

<main role="main">
    <h4 class="h4 mb-3 font-weight-normal">Are you sure you want to cancel your <?php echo $labName ?> account?</h4>
    <form class="form-verify" method="post">
        <input type="hidden" id="hiddenVerificationCode" name="hiddenVerificationCode" value="<?php echo $verificationCode ?>">
        <input type="hidden" id="arNo" name="arNo" value="<?php echo $arNo ?>">

        <div class="form-group">
            <input type="checkbox" name="chkCancel" id="chkCancel" class="form-check-input" value="1">
            <label for="chkCancel">Yes, cancel my account</label>
        </div>

        <div class="form-group">
            <button class="btn btn-lg btn-danger btn-block" type="submit" name="btnSubmit" value="1">Cancel Account</button>
        </div>
    </form>
</main>

<div class="modal fade" id="accountDeletedModal" tabindex="-1" role="dialog" aria-labelledby="accountDeletedModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="accountDeletedModalLabel"></h5>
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

<div class="modal fade" id="errorModal" tabindex="-1" role="dialog" aria-labelledby="errorModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="errorModalLabel"></h5>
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
<script type="text/javascript" src="js/cancel.js"></script>
</body>
</html>