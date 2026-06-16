<?php namespace Glider\Region\FormWidgets;

use Backend\Classes\FormWidgetBase;

/**
 * boximage Form Widget
 */
class Boximage extends FormWidgetBase
{
    /**
     * @inheritDoc
     */
    protected $defaultAlias = 'glider_region_boximage';

    public $prompt = 'backend::lang.mediafinder.default_prompt';
    public $imageWidth = null;

    /**
     * @var int Preview image height
     */
    public $imageHeight = null;

    /**
     * @var bool is field in repeater
     */
    public $inRepeater = false;
    /**
     * @inheritDoc
     */
    public function init()
    {
        $this->fillFromConfig([
            'imageWidth',
            'imageHeight',
            'inRepeater',
        ]);

        if ($this->formField->disabled) {
            $this->previewMode = true;
        }
    }

    /**
     * @inheritDoc
     */
    public function render()
    {
        $this->prepareVars();
        return $this->makePartial('boximage');
    }

    /**
     * Prepares the form widget view data
     */
    public function prepareVars()
    {
        $value = $this->getLoadValue();

        $path = is_array($value) ? $value['path'] : $value;
        $alt = is_array($value) ? $value['alt'] : $value;

        $this->vars['name'] = $this->formField->getName();
        $this->vars['model'] = $this->model;
        $this->vars['value'] = $path;
        $this->vars['alt'] = $alt;
        $this->vars['imageUrl'] = $path ?? '';
        $this->vars['field'] = $this->formField;
        $this->vars['imageWidth'] = $this->imageWidth;
        $this->vars['imageHeight'] = $this->imageHeight;
    }

    /**
     * @inheritDoc
     */
    public function loadAssets()
    {
        $this->addCss('css/boximage.css', 'glider.region');
        $this->addJs('js/boximage.js', 'glider.region');
    }

    /**
     * @inheritDoc
     */
    public function getSaveValue($value)
    {
        if ($this->formField->disabled || $this->formField->hidden) {
            return FormField::NO_SAVE_DATA;
        }

        return $value;
    }

    public function onLoadAttachmentConfig()
    {
        $config = $this->formField->config;

        $this->vars['title'] = post('alt', '');
        $this->vars['thumbUrl'] = post('imageSrc', '');
        $this->vars['configSaveHandler'] = (isset($config['inRepeater']) && $config['inRepeater']) ? 'formImageboxFix::onSaveAttachmentConfig' : $this->getEventHandler('onSaveAttachmentConfig');

        return $this->makePartial('config_form');
    }

    public function onSaveAttachmentConfig()
    {
        try {
            return ['alt' => post('title')];
        }
        catch (Exception $ex) {
            return json_encode(['error' => $ex->getMessage()]);
        }
    }
}
