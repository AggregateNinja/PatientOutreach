<?php
/**
 * Created by PhpStorm.
 * User: Edd
 * Date: 3/20/2020
 * Time: 10:16 AM
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/*require_once 'DOS/Proxy.php';

$key = "";
$iv = "";
if (array_key_exists("y", $_SESSION)) {
    $key = $_SESSION['y'];
    //unset($_SESSION['y']);
}
if (array_key_exists("z",$_SESSION)) {
    $iv = $_SESSION['z'];
    //unset($_SESSION['z']);
}
$proxy = new Proxy(array(
    "Key" => $key,
    "InitVector" => $iv,
    "EncData" => array(
        "orderId" => $_SESSION['orderId'],
        "id" => $_SESSION['id']
    )
));
$proxy->decrypt();
$rawData = $proxy->getRawData();

echo "<pre>"; print_r($rawData); echo "</pre>";*/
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
    <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- Ensures optimal rendering on mobile devices. -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge" /> <!-- Optimal Internet Explorer compatibility -->
    <title>Payment</title>

    <!-- Bootstrap core CSS -->
    <link href="/patients/css/bootstrap.css" rel="stylesheet" crossorigin="anonymous">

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
    <link href="css/payment.css" rel="stylesheet">
</head>
<body class="text-center">
<header class="navbar navbar-expand navbar-dark flex-column flex-md-row bd-navbar">
    <nav class="navbar navbar-expand-md navbar-dark bg-danger mb-4">
        <a class="navbar-brand" href="#">Payment</a>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item">
                    <a class="nav-link" id="login" href="#">Login</a>
                </li>
            </ul>
        </div>
    </nav>
</header>


<main role="main" id="main">
    <h4 class="h4 mb-3 font-weight-normal">Please submit a payment to confirm this lab test order</h4>
    <h5 class="h5 mb-1 font-weight-normal">Total Price: $150.00</h5>
    <script src="https://www.paypal.com/sdk/js?client-id=AQ7Yc0ab4yOUJLBqcNwdzo5y2saW1HoTrswI0_fH6NYXG8YMXMhJw2lb89AufNrUM1a0QNxQAmUVVV74"></script>

    <div id="paypal-button-container"></div>
</main>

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

<script type="text/javascript" src="/outreach/js/jquery-2.1.0.min.js"></script>
<script type="text/javascript" src="/patients/js/bootstrap.js"></script>
<script type="text/javascript" src="js/payment.js"></script>
</body>
</html>
