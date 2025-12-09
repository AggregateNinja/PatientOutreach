<?php
/**
 * Created by PhpStorm.
 * User: Edd
 * Date: 3/17/2020
 * Time: 2:41 PM
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!array_key_exists("orderId", $_SESSION) || !array_key_exists("id", $_SESSION) || !array_key_exists("y", $_SESSION) || !array_key_exists("z", $_SESSION)
    || !isset($_SESSION['orderId']) || !isset($_SESSION['id']) || !isset($_SESSION['y']) || !isset($_SESSION['z'])
    || empty($_SESSION['orderId']) || empty($_SESSION['id']) || empty($_SESSION['y']) || empty($_SESSION['z'])) {
    $_SESSION = array();
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }
    if (session_status() == PHP_SESSION_ACTIVE) {
        session_destroy();
    }
    header("Location: /patients/register/");
    die();
}

require_once 'DOS/Proxy.php';
require_once 'Utility/Auth.php';
require_once 'Utility/IPatientConfig.php';
require_once 'DAOS/EntryOrderDAO.php';

$key = "";
$iv = "";
if (array_key_exists("y", $_SESSION)) {
    $key = $_SESSION['y'];
}
if (array_key_exists("z",$_SESSION)) {
    $iv = $_SESSION['z'];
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

$orderId = $rawData['orderId'];
$userId = $rawData['id'];

$currYear = date("Y");

$searchLink = "";
$auth = new Auth(array("IncludeDetailedInfo" => true, "PatientRegistered" => true));
$user = $auth->User;

//echo "<pre>"; print_r($user); echo "</pre>";
if (isset($user) && $user instanceof User && $user->isVerified) {
    $searchLink = "<li class=\"nav-item\"><a class=\"nav-link\" id=\"results\" href=\"#\">Results</a></li>";
}

$idCardsText = "Save Insurance &amp; Identification Cards To This Order";
if (EntryOrderDAO::hasIdsCards($orderId)) {
    $idCardsText = "Edit Insurance &amp; Identification Cards";
}
?>

<!doctype html>
<html lang="en" class="h-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="Computer Service and Support">
    <title>View Requisition</title>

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
    <link href="css/requisition.css" rel="stylesheet">
</head>
<body class="text-center">
<input type="hidden" id="orderId" name="orderId" value="<?php echo $orderId ?>">

<header class="navbar navbar-expand navbar-dark flex-column flex-md-row bd-navbar">
    <nav class="navbar navbar-expand-md navbar-dark bg-danger mb-4">
        <!--<a class="navbar-brand" href="#">Top navbar</a>-->
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item">
                    <a class="nav-link" id="logout" href="#">Logout</a>
                </li>
                <?php echo $searchLink ?>
            </ul>
        </div>
    </nav>
</header>

<main role="main">
    <div class="container">
        <div class="row">
            <div class="col">
                <a href="<?php echo IPatientConfig::Directory . "/cards"; ?>" class="btn btn-lg btn-danger btn-block"><h4 class="h4 font-weight-normal"><?php echo $idCardsText ?></h4></a>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <h4 class="h4 mb-3 font-weight-normal">Please save or print this label barcode and provide to the laboratory testing facility</h4>
                <div id="frameContainerLabel"></div>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <h4 class="h4 mb-3 font-weight-normal">Requisition Form</h4>
                <div id="frameContainerReq"></div>
            </div>
        </div>
    </div>
</main>

<footer class="footer mt-auto text-center">
    <div class="container">
        <span class="text-muted">Powered by Computer Service &amp; Support Laboratory Systems, Inc. <img class="mb-4" id="csslisLogo" src="/patients/images/frame32.gif" alt="" width="32" height="32"> &copy; <?php echo $currYear ?></span>
    </div>
</footer>

<script type="text/javascript" src="/outreach/js/jquery-2.1.0.min.js"></script>
<script type="text/javascript" src="js/requisition.js"></script>
</body>
</html>