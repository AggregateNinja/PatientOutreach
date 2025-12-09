<?php
/**
 * Created by PhpStorm.
 * User: Edd
 * Date: 3/23/2022
 * Time: 2:34 PM
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_POST['action']) && !empty($_POST['action']) && isset($_SESSION['y']) && isset($_SESSION['z']) && isset($_SESSION['id'])) {
    $action = $_POST['action'];

    if ($action == 1) {
        require_once 'DOS/Proxy.php';
        require_once 'DAOS/EntryOrderDAO.php';
        require_once 'Utility/IPatientConfig.php';
        require_once 'Utility/PatientCardsValidator.php';

        function saveImage($encodedImage, $imageName) {
            $imageDataPieces = explode(",", $encodedImage);
            $encodedImage = $imageDataPieces[1];
            $decodedImage = base64_decode($encodedImage);

            $image = new Imagick();
            $image->readimageblob($decodedImage);
            $image->trimImage(100);
            $image->setOption('jpeg:extent', '500kb');

            $imageBlob = $image->getImageBlob();

            ob_start();
            echo $imageBlob;
            $output_so_far = ob_get_contents();
            ob_clean();
            $fileName =  $imageName . "_" . date("Ymdhis") . ".png";
            file_put_contents($fileName , $output_so_far);

            return $fileName;

        }

        $validator = new PatientCardsValidator($_POST);
        $isValid = $validator->validate();

        if ($isValid) {


            $filePath = $_SERVER['DOCUMENT_ROOT'] . "/patients/cards/";

            $licenseFrontFileName = saveImage($_POST['licenseFrontUrl'], "licenseFront");
            $licenseBackFileName = saveImage($_POST['licenseBackUrl'], "licenseBack");

            $licenseFrontFilePath =  $filePath . $licenseFrontFileName;
            $licenseBackFilePath = $filePath . $licenseBackFileName;



            $images = array($licenseFrontFilePath, $licenseBackFilePath);

            $insuranceFileName = null;
            $insuranceFilePath = null;
            if (isset($_POST['insuranceUrl']) && !empty($_POST['insuranceUrl'])) {
                $insuranceFileName = saveImage($_POST['insuranceUrl'], "insurance");
                $insuranceFilePath = $filePath . $insuranceFileName;
                $images[] = $insuranceFilePath;
            }

            //echo "<pre>"; print_r($images); echo "</pre>";

            //echo $_SERVER['DOCUMENT_ROOT'];

            $pdf = new Imagick($images);

            $pdf->setImageFormat('pdf');

            $combinedFileName = 'combined_' . date("Ymdhis") . '.pdf';

            $pdf->writeImages($filePath . $combinedFileName, true);

            //$pdfFile = $pdf->getImageBlob();

            $pdfFile = file_get_contents($filePath . $combinedFileName);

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

            EntryOrderDAO::saveRequisitionPdf($orderId, $userId, $pdfFile, $combinedFileName);
            EntryOrderDAO::saveIdCardsInfo($orderId, $userId, $licenseFrontFileName, $licenseBackFileName, $insuranceFileName);

            header("Location: " . IPatientConfig::Directory . "/cards");
        } else {

            $_SESSION['ErrorMessages'] = $validator->ErrorMessages;
            $_SESSION['InputFields'] = $_POST;

            header("Location: " . IPatientConfig::Directory . "/cards");
        }



    } else if ($action == 2) { // logout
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
        echo 1;
    } else if ($action == 3) {
        $imageUrl = $_POST['imageUrl'];

        $imageDataPieces = explode(",", $imageUrl);
        $encodedImage = $imageDataPieces[1];
        $decodedImage = base64_decode($encodedImage);

        $image = new Imagick();
        $image->readimageblob($decodedImage);
        $image->trimImage(100);
        $image->setOption('jpeg:extent', '500kb');

        $imageBlob = "data:image/jpeg;base64," . base64_encode($image->getImageBlob());

        echo $imageBlob;


    }
}