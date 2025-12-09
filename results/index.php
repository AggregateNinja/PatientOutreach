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

if (!array_key_exists("token", $_SESSION) || !array_key_exists("id", $_SESSION) || !array_key_exists("type", $_SESSION)
    || !isset($_SESSION['token']) || !isset($_SESSION['id']) || !isset($_SESSION['type'])
    || empty($_SESSION['token']) || empty($_SESSION['id']) || empty($_SESSION['type'])) {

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
    header("Location: /login/");
    die();
}

require_once 'DOS/Proxy.php';
require_once 'DAOS/UserDAO.php';
require_once 'Utility/Auth.php';
require_once 'DAOS/OrderSearchDAO.php';
require_once 'Utility/IPatientConfig.php';


/*
$auth = new Auth();
$user = $auth->User;
//$idUsers = $user->idUsers;
$idUsers = $_SESSION['id'];

$data = OrderSearchDAO::getPatientResultSearch(array("idUsers" => $user->idUsers));
$idOrders = "";
$reportType = "";
$key = "";
$iv = "";
if (count($data) > 0) {
    $proxy = new Proxy(array(
        "Key" => $_SESSION['y'],
        "InitVector" => $_SESSION['z'],
        "RawData" => array(
            "orderId" => $data['idOrders'],
            "reportType" => $data['reportType']
        )
    ));
    $proxy->encrypt();
    $encData = $proxy->getEncData();

    $idOrders = $encData['orderId'];
    $reportType = $encData['reportType'];
    $key = $proxy->getKey();
    $iv = $proxy->getInitVector();
}*/


if (isset($_SESSION['orderId']) && isset($_SESSION['reportType'])) {
    $auth = new Auth();
    $user = $auth->User;

    $key = $_SESSION['y'];
    $iv = $_SESSION['z'];
    $proxy = new Proxy(array(
        "Key" => $key,
        "InitVector" => $iv,
        "EncData" => array(
            "orderId" => $_SESSION['orderId'],
            "reportType" => $_SESSION['reportType'],
            "userId" => $_SESSION['id']
        )
    ));
    $proxy->decrypt();
    $rawData = $proxy->getRawData();
    $idOrders = $rawData['orderId'];
    $reportType = $rawData['reportType'];
    $idUsers = $rawData['userId'];

    /*$idOrders = $_SESSION['orderId'];
    $reportType = $_SESSION['reportType'];
    $idUsers = $_SESSION['id'];*/

} else {
    // error
}

$currYear = date("Y");
$directory = IPatientConfig::Directory;
?>

<!doctype html>
<html lang="en" class="h-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="Computer Service and Support">
    <title>View Results</title>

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
    <link href="<?php echo $directory ?>/css/nav.css" rel="stylesheet">
    <link href="css/results.css" rel="stylesheet">
</head>
<body class="text-center d-flex flex-column h-100">
<input type="hidden" name="orderId" id="orderId" value="<?php echo $idOrders ?>" />
<input type="hidden" name="reportType" id="reportType" value="<?php echo $reportType ?>" />
<input type="hidden" name="userId" id="userId" value="<?php echo $idUsers ?>" />
<input type="hidden" name="y" id="y" value="<?php echo $key ?>" />
<input type="hidden" name="z" id="z" value="<?php echo $iv ?>" />

<header class="navbar navbar-expand navbar-dark flex-column flex-md-row bd-navbar">
    <nav class="navbar navbar-expand-md navbar-dark bg-danger mb-4">
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item">
                    <a class="nav-link" id="logout" href="#">Logout</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $directory ?>/search/">Results</a>
                </li>
            </ul>
        </div>
    </nav>
</header>

<main role="main" class="text-center">
    <div class="container">
        <h4 class="h4 mb-3 font-weight-normal">Patient Result Report</h4>
        <div id="frameContainer"></div>
    </div>
</main>

<footer class="footer mt-auto text-center">
    <div class="container">
        <span class="text-muted">Powered by Computer Service &amp; Support Laboratory Systems, Inc. <img class="mb-4" id="csslisLogo" src="<?php echo $directory ?>/images/frame32.gif" alt="" width="32" height="32"> &copy; <?php echo $currYear ?></span>
    </div>
</footer>

<script type="text/javascript" src="/outreach/js/jquery-2.1.0.min.js"></script>
<script type="text/javascript" src="js/results.js"></script>
</body>
</html>