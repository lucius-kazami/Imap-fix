<?php namespace Glider\Region\FormWidgets;

use Backend\Classes\FormWidgetBase;

/**
 * coordplace Form Widget
 */
class Coordplace extends FormWidgetBase
{
    /**
     * @inheritDoc
     */
    protected $defaultAlias = 'glider_region_coordplace';

    /**
     * @inheritDoc
     */
    public function init()
    {
    }

    /**
     * @inheritDoc
     */
    public function render()
    {
        $this->prepareVars();
        return $this->makePartial('coordplace');
    }

    /**
     * Prepares the form widget view data
     */
    public function prepareVars()
    {
        $this->vars['name'] = $this->formField->getName();
        $this->vars['value'] = $this->getLoadValue();
        $this->vars['model'] = $this->model;
    }

    /**
     * @inheritDoc
     */
    public function loadAssets()
    {
        // $this->addJs('https://api-maps.yandex.ru/2.1/?lang=ru_RU' );
        // $this->addJs('https://unpkg.com/leaflet@1.7.1/dist/leaflet.js');
        // $this->addCss('https://unpkg.com/leaflet@1.7.1/dist/leaflet.css');
        // $this->addCss('css/coordplace.css', 'glider.region');
        $this->addJs('js/coordplace.js', 'glider.region');
    }

    /**
     * @inheritDoc
     */
    public function getSaveValue($value)
    {
        return $value;
    }
}
