<?php

namespace App\Filters;

use App\Models\LoginModel;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $loginModel = new LoginModel(); // here model is intialized
        $uri = service('uri');
        $url = $uri->getSegment(1);
        if (!empty($url)) {
            $urlToLand = 'login?redirect=' . $url;
        } else {
            $urlToLand = base_url('login');
        }
        if (!empty($_COOKIE['_HEID']) && !empty($_COOKIE['hashTag']) && !empty($_COOKIE['secCheck']) && !empty($_COOKIE['sessionId'])) {
            $outputValue = $loginModel->checkUserValidityData();
            if (!empty($outputValue->userId)) {
                //    define('userdata', $outputValue);
                if ($outputValue->sessionExpiry > date('Y-m-d H:i:s')) {
                    // Do Nothing
                    if ($outputValue->defaultShopId == 0) {
                        if ($url !== 'defaultShopToWork') {
                            return redirect()->to(base_url('defaultShopToWork?redirect=' . $url));
                        }
                    }
                } else {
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
                    return redirect()->to(base_url($urlToLand));
                }
            } else {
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
                return redirect()->to(base_url($urlToLand));
            }
        } else {
            return redirect()->to(base_url($urlToLand));
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}
