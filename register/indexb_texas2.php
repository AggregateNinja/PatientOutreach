<?php
/**
 * Created by PhpStorm.
 * User: Edd
 * Date: 3/16/2020
 * Time: 1:50 PM
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'Utility/IPatientConfig.php';

if (isset($_POST['inputRecordLocator']) && isset($_POST['inputFirstName']) && isset($_POST['inputLastName']) && isset($_POST['inputEmail1'])
    && isset($_POST['inputEmail2']) && isset($_POST['acceptEmail'])  && isset($_POST['inputPassword1']) && isset($_POST['inputPassword2'])
    && isset($_POST['btnSubmit']) && $_POST['btnSubmit'] == "1" && isset($_POST['inputDob'])) {

    $inputEmail1 = filter_var(trim($_POST['inputEmail1']), FILTER_SANITIZE_EMAIL);
    $inputEmail2 = filter_var(trim($_POST['inputEmail2']), FILTER_SANITIZE_EMAIL);

    if (!empty($inputEmail1) && !empty($inputEmail2)) {

        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) { // It is a proxy address
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            $ip = $_SERVER['REMOTE_ADDR'];
        }
        $ip = ip2long($ip);

        // validate fields
        // required field are filled out
        // valid phone number
        // acceptEmail input equals 1
        // emails match
        // passwords match

        require_once 'DAOS/SubscriberDAO.php';
        require_once 'DAOS/PatientDAO.php';
        require_once 'DAOS/AdminDAO.php';
        require_once 'Utility/Auth.php';
        require_once 'DOS/Patient.php';
        require_once 'DOS/Subscriber.php';
        require_once 'DAOS/UserDAO.php';
        require_once 'DAOS/EntryOrderDAO.php';
        require_once 'DOS/Proxy.php';
        require_once 'DOS/EmailController.php';

        require_once 'Utility/FormValidator.php';

        $inputFields = array(
            "arNo" => $_POST['inputRecordLocator'],
            "firstName" => $_POST['inputFirstName'],
            "lastName" => $_POST['inputLastName'],
            "dob" => $_POST['inputDob'],
            "email" => $inputEmail1,
            "acceptEmail" => $_POST['acceptEmail'],
            "password" => $_POST['inputPassword1'],
            "password2" => $_POST['inputPassword2'],
            "Ip" => $ip,
            "typeId" => 4
        );
        $isValid = true;

        $proxy = new Proxy(array(
            "RawData" => $_POST
        ));
        $proxy->encrypt();

        if (!isset($_POST['inputEmail1']) || empty($inputEmail1) || !isset($_POST['inputEmail2']) || empty($inputEmail2)) {
            $_SESSION['errMsg']['email'] = "Email address is required";
            $isValid = false;
        }
        if (UserDAO::userEmailExists($inputFields['email'], true)) {
            // an active user is already registered with this email
            $_SESSION['errMsg']['email'] = "Email address already exists";
            $isValid = false;
        }
        if ($inputEmail1 != $inputEmail2) {
            $_SESSION['errMsg']['email'] = "Email addresses don't match";
            $isValid = false;
        }
        if (!FormValidator::isValidEmail($inputEmail1, true)) {
            $_SESSION['errMsg']['email'] = "Invalid email address";
            $isValid = false;
        }
        if ($_POST['inputPassword1'] != $_POST['inputPassword2']) {
            $_SESSION['errMsg']['password1'] = "Passwords don't match";
            $isValid = false;
        }
        if (strlen($_POST['inputPassword1']) < 8) {
            $_SESSION['errMsg']['password2'] = "Password must be at least 8 characters";
            $isValid = false;
        }
        if (strtolower($_POST['inputPassword1']) == $_POST['inputPassword1']) {
            $_SESSION['errMsg']['password3'] = "Password must contain at least one upper case letter";
            $isValid = false;
        }
        if (strtoupper($_POST['inputPassword1']) == $_POST['inputPassword1']) {
            $_SESSION['errMsg']['password4'] = "Password must contain at least one lower case letter";
            $isValid = false;
        }
        if (1 !== preg_match('~[0-9]~', $_POST['inputPassword1'])) {
            $_SESSION['errMsg']['password5'] = "Password must contain at least one number";
            $isValid = false;
        }
        if (!isset($_POST['acceptEmail']) || $_POST['acceptEmail'] == 0) {
            $_SESSION['errMsg']['acceptEmail'] = "Email notification is required for account verification";
            $isValid = false;
        }

        if (empty($_POST['inputDob'])) {
            $_SESSION['errMsg']['dob'] = "Date of birth is not set";
            $isValid = false;
        } else {
            $format = 'm/d/Y';
            $dteDob = DateTime::createFromFormat($format, $_POST['inputDob']);
            if (!$dteDob || $dteDob->format($format) != $_POST['inputDob']) {
                $_SESSION['errMsg']['dob'] = "Date of birth must be in format MM/DD/YYYY";
                $isValid = false;
            }
        }

        if ($isValid == false) {
            $_SESSION['inputFields'] = $proxy->getEncData();
            $_SESSION['y'] = $proxy->getKey();
            $_SESSION['z'] = $proxy->getInitVector();
            header("Location: /patients/register/");
            die();
        }

        $patient = PatientDAO::getPatient($inputFields);

        if ($patient instanceof Patient && isset($patient->idPatients) && !empty($patient->idPatients)) {
            $inputFields['patientNo'] = $patient->arNo;
            $inputFields['patientId'] = $patient->idPatients;

            $inputFields['adminUserId'] = 1;

            // Create patient web user
            $adminDAO = new AdminDAO();
            $userAdded = $adminDAO->addUser($inputFields);

            $aryUserDAO = array(
                "email" => $inputEmail1,
                "typeId" => 4,
                "ip" => $ip
            );
            $userDAO = new UserDAO($aryUserDAO);
            $userDAO->getUserByEmail();

            $idUsers = $userDAO->User->idUsers;
            $verificationCode = $userDAO->User->verificationCode;

            $currDate = date("m/d/Y");
            $currDateTime = date("m/d/Y h:i A");


            $labName = IPatientConfig::LabName;
            $url = IPatientConfig::HTTP . "://" . IPatientConfig::URL . "/";
            $patientName = $inputFields['firstName'] . " " . $inputFields['lastName'];
            $logoFileName = IPatientConfig::Logo;
            //$logoFileName = "Avalon_Box.png";
            $senderEmail = IPatientConfig::Email;
            $logoWidth = IPatientConfig::LogoWidth;
            $logoHeight = IPatientConfig::LogoHeight;
            $htmlBody = "<html>
        <body bgcolor=\"#ffffff\">
        
        <table bgcolor=\"#ffffff\" width=\"620\" border=\"0\" align=\"center\" cellpadding=\"0\" cellspacing=\"0\">
            <tr>
                <td align=\"center\"><font face=\"Arial, sans-serif\" size=\"1\" color=\"#000000\"><font color=\"#999999\">
                        Add <font color=\"#35792A\">$senderEmail</font> to your address book to avoid missing important emails.
                    </font></font></td>
            </tr>    
            <td bgcolor=\"#ffffff\">
                <table bgcolor=\"#ffffff\" width=\"600\" border=\"0\" align=\"center\" cellpadding=\"5\" cellspacing=\"0\">
                    <tr>
                        <td bgcolor=\"#ffffff\">
                            <a href=\"$url\" target=\"_blank\"><img src=\"" . $url . "images/" . $logoFileName . "\" title=\"$labName\" height=\"$logoHeight\" width=\"$logoWidth\" border=\"0\"></a>
                        </td>
                    </tr>
                </table>    
                <table bgcolor=\"#ffffff\" width=\"600\" border=\"0\" align=\"center\" cellpadding=\"5\" cellspacing=\"0\">
                    <tr>
                        <td bgcolor=\"#F2F2F2\"><img src=\"" . $url . "images/clear.gif\" height=\"1\" width=\"1\"></td>
                        <td bgcolor=\"#F2F2F2\"><img src=\"" . $url . "images/clear.gif\" height=\"1\" width=\"1\"></td>
                        <td bgcolor=\"#F2F2F2\"><img src=\"" . $url . "images/clear.gif\" height=\"1\" width=\"1\"></td>
                    </tr>
                    <tr>
                        <td bgcolor=\"#FFFFFF\">
                            <img src=\"" . $url . "images/clear.gif\" height=\"1\" width=\"1\">
                        </td>
                        <td>
                            <table bgcolor=\"#ffffff\" border=\"0\" cellpadding=\"5\" cellspacing=\"10\">
                                <tr>
                                    <td>
                                        <center>
                                            <font face=\"Arial, serif\" size=\"3\" color=\"#00A7C0\"><b>Confirm Creation of Your $labName Account</b></font>
                                        </center>
                                        <br>
                                        <font face=\"Arial,sans-serif\" size=\"2\" color=\"#000000\">
                                            Dear $patientName:
                                            <br><br>
                                            
                                            You are receiving this email to confirm that you signed up for a $labName Account.
                                            <br><br>
                                            
                                            Please follow the instructions below to confirm your account.
                                            <br><br>
                                            
                                            Your unique patient ID is 
                                            <br>
                                            <b>" . $inputFields['patientNo'] . "</b>
                                            <br>Please save this number for logging into your account.
                                            <br><br>
                                            
                                            Your account verification code is
                                            <br>
                                            <b>$verificationCode</b>       
                                            <br><br>
                                             
                                            <b>Confirm Your $labName Account</b>
                                            <br>
                                            Go to the <a href=\"" . $url . "verify/?id=" . $inputFields['patientNo'] . "&verificationCode=$verificationCode\">Account Confirmation page</a> 
                                            to verify your email address. Enter your account verification code to confirm the creation of your $labName Account.
                                            <br><br>
                                                                                        
                                            Please do not reply to this message.
                                        </font>
                                    </td>
                                </tr>
                            </table>
                        </td>
                        <td bgcolor=\"#F2F2F2\"><img src=\"" . $url . "images/clear.gif\" height=\"1\" width=\"1\"></td>
                    </tr>
                    <tr>
                        <td bgcolor=\"#F2F2F2\"><img src=\"" . $url . "images/clear.gif\" height=\"1\" width=\"1\"></td>
                        <td bgcolor=\"#F2F2F2\"><img src=\"" . $url . "images/clear.gif\" height=\"1\" width=\"1\"></td>
                        <td bgcolor=\"#F2F2F2\"><img src=\"" . $url . "images/clear.gif\" height=\"1\" width=\"1\"></td>
                    </tr>
                </table>
            </td>
        </table>
        <table bgcolor=\"#ffffff\" width=\"550\" border=\"0\" align=\"center\" cellpadding=\"10\" cellspacing=\"0\">
            <tr>
                <td>
                    <font face=\"Arial, sans-serif\" size=\"1\" color=\"#000000\">
                    Unauthorized access or use of $labName Outreach Portal may result in disciplinary action and civil or criminal liability. 
                    All information transmitted by, received from, or stored in this system is the property of $labName and is to be used solely 
                    for $labName business purposes. $labName may monitor, intercept, access and disclose all usage, consistent with 
                    company policy and applicable law. Use of this system constitutes consent to these terms.
                    </font>
                </td>
            </tr>
        </table>
        <br clear=\"both\">
        </body>
        </html>";
            $aryParams = array(
                "Sender" => $senderEmail,
                "SenderName" => $labName,
                "Recipient" => $inputFields['email'],
                "Subject" => "Registration Email Confirmation",
                "HtmlBody" => $htmlBody,
                "TextBody" => "Please go to " . $url . "verify/ to confirm your account.",
                "Host" => IPatientConfig::EmailHost,
                "Port" => IPatientConfig::EmailPort,
                "Username" => IPatientConfig::EmailUsername,
                "Password" => IPatientConfig::EmailPassword
            );
            $emailController = new EmailController($aryParams);
            $emailController->send();

            header("Location: /register/registered.php?email=" . $inputFields['email']);
        } else {
            // error patient not found
            $_SESSION['inputFields'] = $_POST;
            $_SESSION['errMsg']['patient'] = "Patient Not Found";
            header("Location: /register/");
            die();
        }

    } else {
        $_SESSION['inputFields'] = $_POST;
        header("Location: /register/");
        die();
    }
} else {
    // error
    $_SESSION['inputFields'] = $_POST;
    header("Location: /register/");
    die();
}

