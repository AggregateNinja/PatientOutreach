<?php
/**
 * Created by PhpStorm.
 * User: Edd
 * Date: 3/20/2020
 * Time: 2:04 PM
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'Utility/IPatientConfig.php';
$labName = IPatientConfig::LabName;
$email = "";
if (array_key_exists("email", $_GET) && isset($_GET['email'])) {
    $email = $_GET['email'];
}
$currYear = date("Y");
?>

<!doctype html>
<html lang="en" class="h-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="Computer Service and Support">
    <title>Account Created</title>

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
</head>
<body class="text-center d-flex flex-column h-100">
<header class="navbar navbar-expand navbar-dark flex-column flex-md-row bd-navbar">
    <nav class="navbar navbar-expand-md navbar-dark bg-danger mb-4">
        <a class="navbar-brand" href="#">Account Created</a>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <!--<ul class="navbar-nav mr-auto">
                <li class="nav-item">
                    Account Created
                </li>
            </ul>-->
        </div>
    </nav>
</header>

<main role="main">
    <h3 class="h3 mb-3">Your <?php echo $labName ?> account has been created!</h3>
    <h4 class="h4 mb-3 font-weight-normal">A confirmation email has been sent to <?php echo $email ?></h4>
    <h5 class="h5 mb-3 font-weight-normal">Your account must be confirmed before logging in to view your test results.</h5>
    <a href="/patients/login/" class="btn btn-danger btn-lg">Go To Account Login</a>
</main>

<footer class="footer mt-auto text-center">
    <div class="container">
        <span class="text-muted">Powered by Computer Service &amp; Support Laboratory Systems, Inc. <img class="mb-4" id="csslisLogo" src="/patients/images/frame32.gif" alt="" width="32" height="32"> &copy; <?php echo $currYear ?></span>
    </div>
</footer>

</body>
</html>