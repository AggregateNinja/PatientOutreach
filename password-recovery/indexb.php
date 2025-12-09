<?php
/**
 * Created by PhpStorm.
 * User: Edd
 * Date: 4/7/2020
 * Time: 10:19 AM
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'Utility/Auth.php';
require_once 'Utility/IPatientConfig.php';

if (isset($_POST['inputEmail']) && isset($_POST['httpHost']) && isset($_POST['requestUri'])
    && $_POST['httpHost'] == $_SERVER['HTTP_HOST'] && $_POST['requestUri'] == '/patients/password-recovery/') {

    require_once 'DAOS/UserDAO.php';
    require_once 'DOS/Proxy.php';

    require_once 'DOS/EmailController.php';

    $httpHost = $_POST['httpHost'];
    $requestUri = $_POST['requestUri'];
    $email = $_POST['inputEmail'];

    // get user by email address
    $userDAO = new UserDAO(array("email" => $email));
    $userDAO->getUserByEmail();
    $user = $userDAO->User;

    $isValid = true;
    if (!isset($user) || !isset($user->idUsers) || $user instanceof PatientUser == false) {
        // email/user invalid
        $_SESSION['errMsg']['email'] = "There's no account associated with this email. Try another email address or create a new account.";
        $isValid = false;
    }

    if ($isValid == false) {
        header("Location: /patients/password-recovery/");
        die();
    } else {

        // generate new verification code and flag account as inactive
        $userDAO->deactivateUser($user->idUsers);
        $verificationCode = $userDAO->updateVerificationCode($user->idUsers);

        $dteNow = new DateTime("now", new DateTimeZone("EDT"));

        $proxy = new Proxy(array(
            "RawData" => array(
                "email" => $email,
                "verificationCode" => $verificationCode,
                "dateSent" => $dteNow->format("Y-m-d H:i:s")
            )
        ));
        $proxy->encrypt();
        $encData = $proxy->getEncData();

        $encEmail = urlencode($encData['email']);
        $encVerificationCode = urlencode($encData['verificationCode']);
        $key = urlencode($proxy->getKey());
        $iv = urlencode($proxy->getInitVector());
        $encDateSent = urlencode($encData['dateSent']);




        // send new verification code to the email address
        // include encrypted email address in the link
        $labName = IPatientConfig::LabName;
        $url = IPatientConfig::HTTP . "://" . IPatientConfig::URL . "/patients/";
        $logoFileName = IPatientConfig::Logo;
        $senderEmail = IPatientConfig::Email;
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
                            <a href=\"$url\" target=\"_blank\"><img src=\"" . $url . "images/" . $logoFileName . "\" title=\"$labName\" height=\"" . IPatientConfig::LogoHeight . "\" width=\"" . IPatientConfig::LogoWidth . "\" border=\"0\"></a>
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
                        <td bgcolor=\"#F2F2F2\">
                            <img src=\"" . $url . "images/clear.gif\" height=\"1\" width=\"1\">
                        </td>
                        <td>
                            <table bgcolor=\"#ffffff\" border=\"0\" cellpadding=\"5\" cellspacing=\"10\">
                                <tr>
                                    <td>
                                        <center>
                                            <font face=\"Arial, serif\" size=\"3\" color=\"#dc3545\"><b>Reset Your $labName Account Password</b></font>
                                        </center>
                                        <br>
                                        <font face=\"Arial,sans-serif\" size=\"2\" color=\"#000000\">
                                            Verification code to reset $labName password
                                            <br><br>
                                            
                                            To reset your password, enter this security code when prompted: <b>$verificationCode</b>
                                            <br><br>
                                            
                                            Sincerely,
                                            <br><br>
                                            
                                            $labName
                                            <br><br>
                                                                                        
                                            <b>Reset Your $labName Account Password</b>
                                            <br>
                                            Go to the <a href=\"" . $url . "password-recovery/email/?e=$encEmail&v=$encVerificationCode&y=$key&z=$iv&d=$encDateSent\">Reset Password Page</a> 
                                            to reset your account password.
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
            "Recipient" => $email,
            "Subject" => "Reset $labName Account Password",
            "HtmlBody" => $htmlBody,
            "TextBody" => "Please go to " . $url . "password-recovery/email/ to confirm your account.",
            "Host" => IPatientConfig::EmailHost,
            "Port" => IPatientConfig::EmailPort,
            "Username" => IPatientConfig::EmailUsername,
            "Password" => IPatientConfig::EmailPassword
        );
        $emailController = new EmailController($aryParams);
        $emailController->send();

        // redirect to verification page with encrypted email address

        /*echo "$email<br/>$verificationCode<br/><br/>";
        echo $encData['email'] . "<br/>" . $encData['verificationCode'] . "<br/><br/>";
        echo "/patients/password-recovery/email/?e=$encEmail&v=$encVerificationCode&y=$key&z=$iv";*/

        header("Location: /patients/password-recovery/email/?e=$encEmail&v=$encVerificationCode&y=$key&z=$iv&d=$encDateSent");
    }




} else {
    // error
    Auth::destroySession();
    header("Location: /patients/login/");
    die();
}
