<?php namespace Glider\Region\Controllers;

use BackendMenu;
use Backend\Classes\Controller;

/**
 * Regions Back-end Controller
 */
class Regions extends Controller
{
    public $implement = [
        'Backend.Behaviors.FormController',
        'Backend.Behaviors.ListController'
    ];

    public $formConfig = 'config_form.yaml';
    public $listConfig = 'config_list.yaml';

    public function __construct()
    {
        parent::__construct();

        BackendMenu::setContext('Glider.Region', 'region', 'regions');


    }

    public function formExtendModel($model)
    {
        $model->getPersons();
    }


}
