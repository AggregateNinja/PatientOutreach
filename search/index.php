<?php
/**
 * Created by PhpStorm.
 * User: Edd
 * Date: 3/31/2020
 * Time: 9:24 AM
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}



if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
    $ip = $_SERVER['HTTP_CLIENT_IP'];
} elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) { // It is a proxy address
    $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
} else {
    $ip = $_SERVER['REMOTE_ADDR'];
}
$ip = ip2long($ip);

require_once 'DOS/Proxy.php';
require_once 'DAOS/UserDAO.php';
require_once 'Utility/Auth.php';
require_once 'DAOS/OrderSearchDAO.php';
require_once 'Utility/IPatientConfig.php';
require_once 'Utility/PatientPageClient.php';

$auth = new Auth(array("IncludeDetailedInfo" => true));
$user = $auth->User;
//$idUsers = $user->idUsers;
$idUsers = $_SESSION['id'];

//echo "<pre>"; print_r($user); echo "</pre>";

$arySearchFields = array(
    "patientId" => $user->arNo
);
$osDAO = new OrderSearchDAO($arySearchFields, $user);

$arySearchData = array (
    "MaxRows" => 100,
    "Offset" => 0,
    "OrderBy" => "orderDate",
    "Direction" => "desc",
    "CurrentPage" => 1,
    "TotalOrders" => 0,
    "TotalPages" => 1,
    "Ip" => $ip
);

$orders = $osDAO->getResultSearch($arySearchData);

$ordersHtml = "";
if ($orders != null && count($orders) > 0) {
    foreach ($orders as $currOrder) {
        $reportType = $currOrder->reportType;
        $accession = $currOrder->accession;
        $idOrders = $currOrder->idOrders;
        $iddoctors = $currOrder->Doctor->iddoctors;
        $idClients = $currOrder->Client->idClients;

        $doctorLastName = $currOrder->Doctor->lastName;
        $doctorFirstName = $currOrder->Doctor->firstName;
        $doctorName = "";
        if (!empty($doctorLastName) && !empty($doctorFirstName)) {
            $doctorName = $doctorFirstName . " " . $doctorLastName;
        } else if (!empty($doctorLastName)) {
            $doctorName = $doctorLastName;
        } else if (!empty($doctorFirstName)) {
            $doctorName = $doctorFirstName;
        }
        $clientName = $currOrder->Client->clientName;

        $orderDate = date("m/d/Y", strtotime($currOrder->orderDate));
        $specimenDate = date("m/d/Y", strtotime($currOrder->specimenDate));

        $ordersHtml .= "
        <tr>
            <td scope='row'><a href=\"javascript:void(0)\" class='view-report' data-id='$idOrders' data-type='$reportType'><i class=\"fas fa-book\"></i></a></td>
            <td>$accession</td>
            <td>$doctorName</td>
            <td>$clientName</td>
            <td>$orderDate</td>
            <td>$specimenDate</td>
        </tr>";
    }
} else {
    $ordersHtml .= "<tr><td colspan='6'>No test results available at this time</td>";
}

$key = $_SESSION['y'];
$iv = $_SESSION['z'];

$pageClient = new PatientPageClient();
$pageClient->addStylesheet("css/search.css");
$pageClient->addScript("js/search.js");
$pageClient->startPagePrint();
$pageClient->printPageHeader();
?>

<main role="main" class="flex-shrink-0">
    <div class="container table-responsive">
        <table class="table table-hover">
            <thead class="thead-light">
            <tr>
                <th scope="col">View Report</th>
                <th scope="col">Accession</th>
                <th scope="col">Doctor</th>
                <th scope="col">Client</th>
                <th scope="col">Date of Service</th>
                <th scope="col">Collection Date</th>
            </tr>
            </thead>
            <tbody>
            <?php echo $ordersHtml ?>
            </tbody>
        </table>
    </div>
</main>

<?php
$pageClient->endPagePrint();

