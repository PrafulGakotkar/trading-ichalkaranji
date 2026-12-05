<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
# import modal
use App\Models\LoginModel;
use App\Models\MenuModal;

/**
 * Class BaseController
 *
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 * Extend this class in any new controllers:
 *     class Home extends BaseController
 *
 * For security be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Instance of the main Request object.
     *
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * An array of helpers to be loaded automatically upon
     * class instantiation. These helpers will be available
     * to all other controllers that extend BaseController.
     *
     * @var list<string>
     */
    protected $helpers = [];

    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */
    // protected $session;

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.

        // E.g.: $this->session = \Config\Services::session();
    }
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

    function checkUserValidity()
    {
        $loginModel = new LoginModel(); // here model is intialized
        if (!empty($_COOKIE['_HEID']) && !empty($_COOKIE['hashTag']) && !empty($_COOKIE['secCheck'])) {
            $outputValue = $loginModel->checkUserValidityData();
            if (!empty($outputValue->userId)) {
                return $outputValue;
            } else {
                $this->userLogout();
            }
        }
    }
    function checkUserAcces($moduleController)
    {
        error_reporting(0);
        $loginModel = new LoginModel(); // here model is intialized
        $outputValue = $loginModel->checkUserAccesData($moduleController);
        if (!empty($outputValue)) {
            // return redirect()->to(base_url('notAllowed'));
        } else {
            return redirect()->to(base_url('notAllowed'));
        }
    }

    function getUserMenuData()
    {
        brandingSeedMenu();
        $MenuModal = new MenuModal();
        return $data = $MenuModal->getUserMenuDetailData();
    }
}
