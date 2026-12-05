<?php

namespace App\Controllers;

use App\Models\LoginModel;

class LoginController extends BaseController
{
    //----------------------------------------------------Start Login Function -------------------------------------//
    public function loginPage()
    {

        // if logged in then redirect to dashboard _HEID
        if (!empty($_COOKIE['_HEID'])) {
            $checkValidUser = $this->checkUserValidity();
            if (!empty($checkValidUser)) {
                return redirect()->to(base_url('dashboard'));
            } else {
                return view('loginPageView');
            }
        } else { //else if not login then view login page
            return view('loginPageView');
        }
    }

    public function loginme() // request of user to login with credentials
    {
        // Post Value
        $userid = $this->request->getPost('userid');
        $password = (string)$this->request->getPost('password');
        $remember = $this->request->getGetPost('remember');
        // $role = $this->request->getGetPost('role');
        $session = \Config\Services::session();
        if (isset($_SESSION['login_attempt'])) {
            $cnt_login_attempt = $_SESSION['login_attempt'];
        } else {
            $cnt_login_attempt = 0;
        }
        if ($cnt_login_attempt < 3) {
            $cnt_login_attempt_new = $cnt_login_attempt + 1;
            $session->setTempdata('login_attempt', $cnt_login_attempt_new, 360);
            // check weather user has entered correct values or not
            $loginModel = new LoginModel(); // here model is intialized
            $outputValue = $loginModel->checkUserValuesForLogin($userid, md5($password));
            // if value is correct then redirect to dashborad
            if (!empty($outputValue)) {
                // If not empty then record login session 
                //get IP of user
                $clientIP = $_SERVER['REMOTE_ADDR'];
                if (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
                    $clientIP = $_SERVER['HTTP_X_FORWARDED_FOR'];
                }
                // generate session id
                $today = date('YmdHi');
                $startDate = date('YmdHi', strtotime('2016-03-14 09:06:00'));
                $range = $today - $startDate;
                $sessionId = rand(0, $range);

                $idRef = $outputValue->userId;
                $loggedTable = 'user_logged_sessions';

                // if Remember is ellected then set cookies for 6 months
                if ($remember == 1) {
                    $time = time() + (86400 * 30 * 12);
                } else { // else set cookies for 6 hrs
                    $time = time() + (21600);
                }
                $loggedSessionData = array(
                    'loggedUserId' => $idRef,
                    'loggedDateTime' => date('Y-m-d H:i:s'),
                    'loogedSeesionId' => $sessionId,
                    'loogedIp' => $clientIP,
                    'loggedStatus' => 1,
                    'sessionExpiry' => date("Y-m-d H:i:s", $time),
                );
                $loginModel->saveTableData($loggedSessionData, $loggedTable);
                $backEnd_role = $outputValue->userRole;

                $userRefId = $outputValue->userRefId;
                $randSecTag = $outputValue->randSecTag;
                $randomHashTag = $outputValue->randomHashTag;
                //set login cookies 
                // set email id	
                $encodeUserId = convert_uuencode($userRefId);
                // setcookie('_HEID', $encodeUserId, $time, "/");
                setcookie('_HEID', $encodeUserId, ['expires' => $time, 'path' => '/', 'httponly' => true, 'samesite' => 'Strict']);
                // set email id	
                // setcookie('hashTag', $randomHashTag, $time, "/");
                setcookie('hashTag', $randomHashTag, ['expires' => $time, 'path' => '/', 'httponly' => true, 'samesite' => 'Strict']);
                // set email id	
                // setcookie('secCheck', $randSecTag, $time, "/");
                setcookie('secCheck', $randSecTag, ['expires' => $time, 'path' => '/', 'httponly' => true, 'samesite' => 'Strict']);
                // set Session Cookies
                setcookie('sessionId', $sessionId, ['expires' => $time, 'path' => '/', 'httponly' => true, 'samesite' => 'Strict']);

                $data = array(
                    'status' => 1,
                    'msg' => 'Login Success',
                    'redirect' => 'dashboard',
                );
            } else { // else value is wrong then resend login page and flash the msg that credentials not matching
                $data = array(
                    'status' => 2,
                    'msg' => 'Invalid User Name or Password. Failed Attempt : ' . $cnt_login_attempt_new . ', Allowed: 3',
                    'redirect' => '',
                );
            }
        } else {
            $data = array(
                'status' => 3,
                'msg' => 'You crossed limit of max three(3) attempt at a time, please try after 6 mins.',
                'redirect' => '',
            );
        }
        echo json_encode($data);
    }
    // Function to logout ie. by killing cookies
    function userLogout()
    {
        // setcookie($cookie_name, $cookie_value, time() - 3600, "/");
        setcookie('_HEID', 'logout', time() - 3600, "/");
        setcookie('hashTag', 'logout', time() - 3600, "/");
        setcookie('secCheck', 'logout', time() - 3600, "/");
        $sessionId = $_COOKIE['sessionId'];
        if (!empty($sessionId)) {
            $loggedTable = 'user_logged_sessions';
            $loginModel = new LoginModel();
            $loginModel->updateTableData($loggedTable, $where = ['loogedSeesionId' => $sessionId], $value = ['loggedStatus' => 0]);
            setcookie('sessionId', 'logout', time() - 3600, "/");
        }
        return redirect()->to(base_url('login'));
    }
    //----------------------------------------------------End Login Function -------------------------------------//
    function notAllowed()
    {
        echo "Sorry You Don't Have Access To This Module! Please Contact Admin!";
    }

    //------------------------------------- Forgot Password Management Start-------------------------------------//
    function forgotPassword()
    {
        error_reporting(0);
        // check did login to this device or not
        // if logged in then redirec to dashboard _HEID
        $userId = $_COOKIE['_HEID'];
        if (!empty($userId)) {
            $checkValidUser = $this->checkUserValidity();
            if (!empty($checkValidUser)) {
                return redirect()->to(base_url('dashboard'));
            } else {
                return view('forgotPasswordPageView');
            }
        } else { //else if not login then view login page
            return view('forgotPasswordPageView');
        }
    }

    function forgotPasswordAjax()
    {
        $outPut = '';
        $email = $this->request->getPost('email');
        $loginModel = new LoginModel();
        $userData = $loginModel->checkPasswordData($email);
        if (!empty($userData)) {
            // generate reset token 
            $tokenData = $loginModel->generatePasswordResetToken($userData->userId);
            // send mail with reset link
            $msg = $this->sendPasswordForwardLinkToUser($userData, $tokenData);
            // $outPut = ['status'=>1,'msg'=>'Password reset link sent on mail, valid for 10 min'];
            $outPut = ['status' => 1, 'msg' => 'Reset Link Sent on Mail. Please Check'];
        } else {
            $outPut = ['status' => 2, 'msg' => 'No record found for ' . $email];
        }
        echo json_encode($outPut);
    }
    function sendPasswordForwardLinkToUser($userData, $tokenData)
    {

        // get mailing details
        $table = 'config_mail';
        $where = ['mailId' => '1'];
        $LoginModel = new LoginModel();
        $mailData = $LoginModel->getTableData($table, $where);

        $email = \Config\Services::email();

        $config['protocol'] = $mailData->protocol; //mail, sendmail, or smtp
        $config['SMTPHost'] = $mailData->smtp_host; // mailer server namee
        $config['SMTPUser'] = $mailData->smtp_user; //user id used to login
        $config['SMTPPass'] = $mailData->smtp_pass; //password to login
        $config['SMTPPort'] = (int)$mailData->smtp_port; //port of mail server
        $config['SMTPCrypto'] = $mailData->smtp_crypto; //port of mail server
        $config['mailType'] = $mailData->mailtype; //port of mail server mailTitle

        $mailFrom = $mailData->smtp_user;
        $mailTitle = $mailData->mailTitle;

        $mailTo = $userData->userEmail;

        // Get Msg Body 
        $resetLink = base_url() . 'passwordResetMailBased?tokenno=' . $tokenData->token_no . '&userid=' . $userData->userRefId . '';
        $msg = '<p>Dear ' . $userData->userFirstName . ' ,</p>
                <p>You have requested to reset your password for ' . commonAttribute['titleName'] . ' account.</p>
                <p>Please click on the link below to reset your password:</p>
                <p><a href="' . $resetLink . '">Reset Password</a></p>
                <p>The link is valid for 10 minutes only.</p>
                <p>Your One-Time Password (OTP) is <strong>' . $tokenData->token_otp . '</strong>.</p>
                <p>Please enter this OTP on the password reset page to verify your identity.</p>
                <p>If you did not request to reset your password, please ignore this email.</p>
                <p>Thank you,</p>
                <p>The  ' . commonAttribute['titleName'] . ' Team</p>
                <hr>
                <p><em>This email is automated. Please do not reply to this message.</em></p>
                <p><em> ' . commonAttribute['titleName'] . ' takes no responsibility for the misuse of this email or its contents.</em></p>';
        $sub = 'Password Reset Link -  ' . commonAttribute['titleName'] . ' ';

        $email->clear();
        $email->initialize($config);
        // Send Mail
        $email->clear();
        $email->setFrom($mailFrom, $mailTitle);
        $email->setTo($mailTo);
        $email->setSubject($sub);
        $email->setMessage($msg); //your message here

        $email->send();
        return $email->printDebugger(['headers']);
    }

    function passwordResetMailBased()
    {
        $tokenno = $this->request->getGet('tokenno');
        $userid = $this->request->getGet('userid');
        $loginModel = new LoginModel();
        $validUserData = $loginModel->getValidUserDataForToken($tokenno, $userid);
        // check valid token for user and validity of user
        if (!empty($validUserData)) {
            $tokenTime = strtotime($validUserData->token_time);
            $currentTimestamp = time();
            // if Expired Token
            if (($currentTimestamp - $tokenTime) < 600) { // if token time is before 10 min
                // Allow To change the Password
                echo view('changePasswordLinkView');
            } else {
                echo "Link Expired! Resend the link <a href='/login'>Back To Login Page</a>";
            }
        } else {
            // if Invalid Token Combination
            echo "Invalid Link <a href='/'>Back To Main Page</a>";
        }
    }

    function resetPasswordWithToken()
    {
        $outPut = '';
        $tokenno = $this->request->getPost('tokenNo');
        $userid = $this->request->getPost('tokeuseridnNo');
        $opt = $this->request->getPost('opt');
        $pass = (string)$this->request->getPost('pass');
        $confirmPass = $this->request->getPost('confirmPass');
        $loginModel = new LoginModel();
        $verifyToken = $loginModel->getTableData($table = 'forgot_pass_token', $where = ['token_no' => $tokenno, 'token_otp' => $opt]);
        if (!empty($verifyToken)) {
            if ($confirmPass == $pass) {
                $verifyToken = $loginModel->getTableData($table = 'forgot_pass_token', $where = ['token_no' => $opt, 'token_otp' => $tokenno]);
                $validUserData = $loginModel->getValidUserDataForToken($tokenno, $userid);
                // check valid token for user and validity of user
                if (!empty($validUserData)) {
                    $tokenTime = strtotime($validUserData->token_time);
                    $currentTimestamp = time();
                    // if Expired Token
                    if (($currentTimestamp - $tokenTime) < 600) { // if token time is before 10 min
                        // Update Password
                        $loginModel->updateTableData($table = 'user_tblregistration', $where = ['userId' => $validUserData->userId], $value = ['userPassword' => md5($pass)]);
                        $outPut = ['status' => 1, 'msg' => 'Password Changed', 'redirect' => 'login'];
                    } else {
                        $outPut = ['status' => 2, 'msg' => 'Link Expired <a href="/login">Back</a> ', 'redirect' => '4'];
                    }
                } else {
                    // if Invalid Token Combination
                    $outPut = ['status' => 2, 'msg' => 'Invalid Details', 'redirect' => '3'];
                }
            } else {
                $outPut = ['status' => 2, 'msg' => 'Password Mismatches', 'redirect' => '2'];
            }
        } else {
            $outPut = ['status' => 2, 'msg' => 'Invalid OTP', 'redirect' => $tokenno];
        }

        echo json_encode($outPut);
    }
    //------------------------------------- Forgot Password Management Start-------------------------------------//

    function changePassword()
    {
        $data['title'] = 'Password Management';
        $data['menu'] = $this->getUserMenuData();
        $uri = service('uri');
        $url = $uri->getSegment(1);
        $foundUserData = array_filter($data['menu'], function ($userDa) use ($url) {
            return $userDa->menuController == $url;
        });
        if (!empty($foundUserData)) {
            $data['userData'] = reset($foundUserData);
            $AppModel = new LoginModel();
            $data['companyData'] = $AppModel->getTableData('mst_company', ['compid ' => 1]);
            $data['user'] = $AppModel->getTableData($table = 'user_tblregistration', ['userId' =>   $data['userData']->userId]);
            return view('changePasswordView', $data);
        } else {
            $data['userData'] = $this->checkUserValidity();
            return view('errors/accessDeniedPageView', $data);
        }
    }

    function changedPassword()
    {

        $userId = $this->request->getPost('user_id');
        $password = (string)$this->request->getPost('oldPass');
        $pass = (string)$this->request->getPost('pass');
        $confirmPass = $this->request->getPost('confirmPass');
        $loginModel = new LoginModel();
        $oldPassword = $loginModel->getRowTableData($table = 'user_tblregistration', ['userId' => $userId, 'userPassword' => md5($password)]);

        if (!empty($oldPassword)) {
            if ($confirmPass == $pass) {
                $loginModel->updateTableData($table = 'user_tblregistration', $where = ['userId' => $userId], $value = ['userPassword' => md5($pass)]);
                $outPut = ['status' => 1, 'msg' => 'Password Changed', 'redirect' => 'login'];
            } else {
                // if Invalid Token Combination
                $outPut = ['status' => 2, 'msg' => 'Password Mismatches', 'redirect' => '3'];
            }
        } else {
            $outPut = ['status' => 2, 'msg' => 'Password invalid', 'redirect' => '2'];
        }
        echo json_encode($outPut);
    }
}
