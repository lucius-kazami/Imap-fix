<?php namespace Glider\Region\Controllers;

use BackendMenu;
use Backend\Classes\Controller;

/**
 * Vilage Back-end Controller
 */
class Vilage extends Controller
{
    public $implement = [
        'Backend.Behaviors.FormController',
        'Backend.Behaviors.ListController',
        'Backend.Behaviors.RelationController'
    ];

    public $formConfig = 'config_form.yaml';
    public $listConfig = 'config_list.yaml';
    public $relationConfig = 'config_relation.yaml';

    public function __construct()
    {
        parent::__construct();

        BackendMenu::setContext('Glider.Region', 'region', 'vilage');
    }

    public function formAfterSave($model)
    {
        $providerIds = post('Vilage.providers', []);
        $model->providers()->sync($providerIds);
    }
}