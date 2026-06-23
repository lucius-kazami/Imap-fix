<?php namespace Glider\Region\Controllers;

use Backend\Facades\BackendAuth;
use BackendMenu;
use Backend\Classes\Controller;

/**
 * Microprovide Back-end Controller
 */
class Microprovide extends Controller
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

        BackendMenu::setContext('Glider.Region', 'region', 'microprovide');
    }

    public function listExtendQuery($query) {
        $user = BackendAuth::getUser();

        if ($user->role_id !=  2) {
            $query->where("user_id", $user->id);
        }
    }
}
