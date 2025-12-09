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

$inputErrorMessages = "";
if (isset($_SESSION['errMsg']) && is_array($_SESSION['errMsg']) && count($_SESSION['errMsg']) > 0) {
    $errMsg = $_SESSION['errMsg'];
    $inputErrorMessages = "<ul class='list-group' id='inputErrorMessages' name='inputErrorMessages'>";
    foreach ($errMsg as $key => $msg) {
        $inputErrorMessages .= "<li class='list-group-item'>$msg</li>";
    }
    $inputErrorMessages .= "</ul>";
}
$_SESSION = array();
unset($_SESSION);

$inputFields = array(
    "inputEmail" => "",
    "httpHost" => $_SERVER['HTTP_HOST'],
    "requestUri" => $_SERVER['REQUEST_URI']
);

/*<input type="hidden" name="httpHost" id="httpHost" value="<?php echo $inputFields['httpHost'] ?>" />
<input type="hidden" name="requestUri" id="requestUri" value="<?php echo $inputFields['requestUri'] ?>" />*/

//echo "<pre>"; print_r($_SERVER); echo "</pre>";

$directory = "/patients";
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
    <link href="<?php echo $directory ?>/css/bootstrap.css" rel="stylesheet" crossorigin="anonymous">
    <!-- Favicons -->
    <link rel="apple-touch-icon" href="<?php echo $directory ?>/images/favicons/apple-touch-icon.png" sizes="180x180">
    <link rel="icon" href="<?php echo $directory ?>/images/frame32.gif" sizes="32x32" type="image/gif">
    <link rel="icon" href="<?php echo $directory ?>/images/frame16.gif" sizes="16x16" type="image/gif">
    <link rel="mask-icon" href="<?php echo $directory ?>/images/favicons/safari-pinned-tab.svg" color="#563d7c">
    <link href="<?php echo $directory ?>/css/fontawesome/css/all.css" rel="stylesheet">
    <meta name="msapplication-config" content="<?php echo $directory ?>/images/favicons/browserconfig.xml">
    <meta name="theme-color" content="#563d7c">
    <meta name="robots" content="noindex, nofollow">
    <!-- Custom styles for this template -->
    <link href="css/password-recovery.css" rel="stylesheet">
</head>
<body class="text-center d-flex flex-column h-100">

<div class="container text-center d-flex h-100">
    <div class="row justify-content-end align-self-center" style="margin: 0 auto;">
        <div class="col-12">
            <h4 class="h4 mb-3 font-weight-normal">Need help with your password?</h4>
            <p>Enter the email you use for logging in to your account, and we'll help you create a new password.</p>
            <form id="form-password-recovery" name="form-password-recovery" action="indexb.php" method="post">
                <input type="hidden" name="httpHost" id="httpHost" value="<?php echo $inputFields['httpHost'] ?>" />
                <input type="hidden" name="requestUri" id="requestUri" value="<?php echo $inputFields['requestUri'] ?>" />

                <div class="form-group">
                    <label for="inputEmail" class="sr-only">Email address</label>
                    <input type="email" id="inputEmail" name="inputEmail" class="form-control" placeholder="Email address" required>
                </div>

                <div class="form-group">
                    <button class="btn btn-lg btn-danger btn-block" type="submit" name="btnSubmit" value="1">Next</button>
                </div>
            </form>

        </div>
        <div class="col-12">
            <a href="<?php echo $directory ?>/login/">Return to login</a>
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
<script type="text/javascript" src="<?php echo $directory ?>/js/bootstrap.js"></script>
<script type="text/javascript" src="js/password-recovery.js"></script>
</body>
</html>
