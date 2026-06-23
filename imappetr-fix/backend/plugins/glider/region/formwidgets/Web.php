<?php namespace Glider\Region\FormWidgets;

use Backend\Classes\FormWidgetBase;

/**
 * coordinates Form Widget
 */
class Web extends FormWidgetBase
{
    /**
     * @inheritDoc
     */
    protected $defaultAlias = 'glider_region_paintwebs';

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
        return $this->makePartial('web');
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
       // $this->addCss('css/coordinates.css', 'glider.region');
        // $this->addJs('https://api-maps.yandex.ru/2.1/?lang=ru_RU' );
        // $this->addJs('https://unpkg.com/leaflet@1.7.1/dist/leaflet.js');
        // $this->addCss('https://unpkg.com/leaflet@1.7.1/dist/leaflet.css');
        // $this->addJs(`import L from 'leaflet'`);
        // $this->addCss('leaflet/dist/leaflet.css');
        $this->addJs('js/web.js', 'glider.region');

    }

    /**
     * @inheritDoc
     */
    public function getSaveValue($value)
    {
        return $value;
    }


}
