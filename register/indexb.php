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

if (isset($_POST['inputFirstName']) && isset($_POST['inputLastName']) && isset($_POST['inputPhoneNumber']) && isset($_POST['inputEmail1'])
    && isset($_POST['inputEmail2']) && isset($_POST['acceptEmail']) && isset($_POST['inputAddress1']) && isset($_POST['inputCity'])
    && isset($_POST['inputState']) && isset($_POST['inputZip']) //&& isset($_POST['inputPassword1']) && isset($_POST['inputPassword2'])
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
        require_once 'DOS/Proxy.php';

        require_once 'DOS/EmailController.php';
        require_once 'DAOS/EntryOrderDAO.php';

        require_once 'DAOS/TestDAO.php';
        require_once 'Utility/IPatientConfig.php';

        require_once 'Utility/FormValidator.php';

        require_once 'DAOS/ClientDAO.php';

        $proxy = new Proxy(array(
            "RawData" => $_POST
        ));
        $proxy->encrypt();

        $inputFields = array(
            "patientNo" => $_POST['inputPatientId'],
            "firstName" => $_POST['inputFirstName'],
            "lastName" => $_POST['inputLastName'],
            "phone" => $_POST['inputPhoneNumber'],
            "email" => $inputEmail1,
            //"email" => $_POST['inputEmail1'],
            "dob" => $_POST['inputDob'],
            "acceptEmail" => $_POST['acceptEmail'],
            "addressStreet" => $_POST['inputAddress1'],
            "addressStreet2" => $_POST['inputAddress2'],
            "addressCity" => $_POST['inputCity'],
            "addressState" => $_POST['inputState'],
            "addressZip" => $_POST['inputZip'],
            "password" => $_POST['inputPassword1'],
            "password2" => $_POST['inputPassword2'],
            //"ethnicity" => $_POST['inputEthnicity'],
            //"gender" => $_POST['inputGender'],
            "Ip" => $ip,
            "relationship" => "self",
            "typeId" => 4
        );
        $isValid = true;

        $existingPatient = false;
        if (isset($_POST['inputExistingPatient']) && $_POST['inputExistingPatient'] == 1) {
            $existingPatient = true;
        }

        if (!isset($_POST['inputEmail1']) || empty($inputEmail1) || !isset($_POST['inputEmail2']) || empty($inputEmail2)) {
            $_SESSION['errMsg']['email'] = "Email address is required";
            $isValid = false;
        }
        /*if (UserDAO::userEmailExists($inputFields['email'], true)) {
            // an active user is already registered with this email
            $_SESSION['errMsg']['email'] = "Email address already exists";
            $isValid = false;
        }*/
        if ($inputEmail1 != $inputEmail2) {
            $_SESSION['errMsg']['email'] = "Email addresses don't match";
            $isValid = false;
        }
        if (!FormValidator::isValidEmail($inputEmail1, true)) {
            $_SESSION['errMsg']['email'] = "Invalid email address";
            $isValid = false;
        }
        if ($_POST['inputPassword1'] != $_POST['inputPassword2']) {
            $_SESSION['errMsg']['password'] = "Passwords don't match";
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
        if (!isset($_POST['acceptEmail']) || $_POST['acceptEmail'] == 0) {
            $_SESSION['errMsg']['acceptEmail'] = "Email notification is required for account verification";
            $isValid = false;
        }
        if (!$existingPatient) {
            if ((!isset($_POST['inputFirstName']) || empty($_POST['inputFirstName']))
                && (!isset($_POST['inputLastName']) || empty($_POST['inputLastName']))) {
                $_SESSION['errMsg']['patientName'] = "First and last name is required";
                $isValid = false;
            } else if (!isset($_POST['inputFirstName']) || empty($_POST['inputFirstName'])) {
                $_SESSION['errMsg']['firstName'] = "First name is required";
                $isValid = false;
            } else if (!isset($_POST['inputLastName']) || empty($_POST['inputLastName'])) {
                $_SESSION['errMsg']['lastName'] = "Last name is required";
                $isValid = false;
            }

            if (!isset($_POST['inputPhoneNumber']) || empty($_POST['inputPhoneNumber'])) {
                $_SESSION['errMsg']['phoneNumber'] = "Phone number is required";
                $isValid = false;
            }

            if ((!isset($_POST['inputAddress1']) || empty($_POST['inputAddress1']))
                && (!isset($_POST['inputCity']) || empty($_POST['inputCity']))
                && (!isset($_POST['inputState']) || empty($_POST['inputState']))
                && (!isset($_POST['inputZip']) || empty($_POST['inputZip']))) {
                $_SESSION['errMsg']['addressCityStateZip'] = "Address, city, state, and zip code are required";
                $isValid = false;
            } else {
                if (!isset($_POST['inputAddress1']) || empty($_POST['inputAddress1'])) {
                    $_SESSION['errMsg']['address'] = "Address is required";
                    $isValid = false;
                } else if (!isset($_POST['inputCity']) || empty($_POST['inputCity'])) {
                    $_SESSION['errMsg']['city'] = "City is required";
                    $isValid = false;
                } else if (!isset($_POST['inputState']) || empty($_POST['inputState'])) {
                    $_SESSION['errMsg']['state'] = "State is required";
                    $isValid = false;
                } else if (!isset($_POST['inputZip']) || empty($_POST['inputZip'])) {
                    $_SESSION['errMsg']['zip'] = "Zip code is required";
                    $isValid = false;
                }
            }
        } else {
            if (!isset($_POST['inputPatientId']) || empty($_POST['inputPatientId'])) {
                $_SESSION['errMsg']['patientId'] = "Patient ID is required";
                $isValid = false;
            }
        }

        if ($isValid == false) {
            $_SESSION['inputFields'] = $proxy->getEncData();
            $_SESSION['y'] = $proxy->getKey();
            $_SESSION['z'] = $proxy->getInitVector();
            header("Location: " . IPatientConfig::Directory . "/register/");
            die();
        }


        if (!$existingPatient) {
            // Create subscriber
            $subscriberIdExists = true;
            while ($subscriberIdExists == true) {
                $subscriberId = Auth::getRandomString2(9, '1234567890');

                if (SubscriberDAO::subscriberArNoExists($subscriberId, false) == false) {
                    $subscriberIdExists = false;
                }
            }
            $inputFields['subscriberNo'] = $subscriberId;
            $inputFields['subscriber'] = SubscriberDAO::insertSubscriber(new Subscriber($inputFields), false);

            // Create patient
            $patientIdExists = true;
            while ($patientIdExists == true) {
                $patientId = Auth::getRandomString2(9, '1234567890');

                if (PatientDAO::patientArNoExists($patientId, false) == false) {
                    $patientIdExists = false;
                }
            }
            $inputFields['patientNo'] = $patientId;
            $inputFields['patientId'] = PatientDAO::insertPatient(new Patient($inputFields), false);
        } else {
            // Try to get the patient
            $patient = PatientDAO::getPatient(array(
                "arNo" => $_POST['inputPatientId'],
                "dob" => $_POST['inputDob']
            ));


            if (!is_bool($patient) && $patient instanceof Patient) {
                $inputFields['patientId'] = $patient->idPatients;
            } else {
                $_SESSION['errMsg']['patientId'] = "Patient not found";
                $isValid = false;

                $_SESSION['inputFields'] = $proxy->getEncData();
                $_SESSION['y'] = $proxy->getKey();
                $_SESSION['z'] = $proxy->getInitVector();
                header("Location: /patients/register/");
                die();
            }

        }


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

        if ($userAdded) {

            //if (!is_numeric($entryOrder)) {
            $labName = IPatientConfig::LabName;
            $url = IPatientConfig::HTTP . "://" . IPatientConfig::URL . IPatientConfig::Directory . "/";
            $patientName = $inputFields['firstName'] . " " . $inputFields['lastName'];
            $logoFileName = IPatientConfig::Logo;
            $senderEmail = IPatientConfig::Email;
            $patientNo = $inputFields['patientNo'];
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

            $proxy = new Proxy(array(
                "RawData" => array(
                    //"orderId" => $entryOrder->idOrders,
                    "id" => $idUsers,
                    "type" => 4
                )
            ));
            $proxy->encrypt();
            $encData = $proxy->getEncData();
            foreach ($encData as $key => $value) {
                $_SESSION[$key] = $value;
            }
            $_SESSION['y'] = $proxy->getKey();
            $_SESSION['z'] = $proxy->getInitVector();


            //header("Location: /patients/complete/index.php?a=$accession&id=" . $inputFields['patientNo']);
            header("Location: " . IPatientConfig::Directory . "/register/registered.php?email=" . $inputFields['email']);
            die();



        } else {
            // error
            $_SESSION['inputFields'] = $proxy->getEncData();
            $_SESSION['y'] = $proxy->getKey();
            $_SESSION['z'] = $proxy->getInitVector();

            $_SESSION['errMsg']['error'] = "Invalid registration fields";
            header("Location: " . IPatientConfig::Directory . "/register/");
            die();
        }

    } else {
        $_SESSION['inputFields'] = $_POST;
        header("Location: " . IPatientConfig::Directory . "/register/");
        die();
    }
} else {
    // error
    $_SESSION['inputFields'] = $_POST;
    header("Location: " . IPatientConfig::Directory . "/register/");
    die();
}

