<?php namespace Glider\Region\Controllers;

use Backend\Facades\BackendAuth;
use BackendMenu;
use Backend\Classes\Controller;
use Illuminate\Support\Facades\Redirect;

use Illuminate\Support\Facades\Cookie;
use JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

/**
 * Access Back-end Controller
 */
class Access extends Controller
{
    /**
     * @var array Behaviors that are implemented by this controller.
     */
    public $implement = [
        'Backend.Behaviors.FormController',
        'Backend.Behaviors.ListController'
    ];

    /**
     * @var string Configuration file for the `FormController` behavior.
     */
    public $formConfig = 'config_form.yaml';

    /**
     * @var string Configuration file for the `ListController` behavior.
     */
    public $listConfig = 'config_list.yaml';

    public function __construct()
    {
        parent::__construct();

        BackendMenu::setContext('Glider.Region', 'region', 'access');
    }

    public function index()
    {
        try {
            // // Get the backend user
            // $backUser = BackendAuth::getUser();

            // //Create a JWT token with user information
            // $token = JWTAuth::fromUser($backUser);

            // // Set the JWT token as a cookie
            // Cookie::queue('backend_user_token', $token, 60); // 60 minutes
            
            // Redirect to the frontend URL
            return redirect()->away(env('ACCESS_URL', 'http://127.0.0.1:8080'));
        } catch (JWTException $e) {
            // Handle JWT exception
            // Redirect or handle the error as needed
        }

        //return  Redirect::to(env('ACCESS_URL', 'http://127.0.0.1:8080') );

        //return  Redirect::to(env('ACCESS_URL', 'http://127.0.0.1:8080/?token=') . BackendAuth::getUser()->password);

    }
}
// http://imap.test.uralsk.kz/?token=