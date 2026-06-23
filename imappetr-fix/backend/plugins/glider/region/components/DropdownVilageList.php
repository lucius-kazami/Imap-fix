<?php namespace Glider\Region\Components;

use Cms\Classes\ComponentBase;
use Glider\Region\Models\Vilage;

class DropdownVilageList extends ComponentBase
{
    public $vilages;

    public function componentDetails()
    {
        return [
            'name'        => 'Выпадающий список сёл',
            'description' => 'Выпадающий список сёл...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $this->prepareVars();
    }

    protected function prepareVars()
    {

        $region_id=post('region', $default = false);
        if ($region_id) {
            $this->vilages = Vilage::where('region_id', $region_id)->get();
        }
        else
        {
            $this->vilages = Vilage::get();
        }

    }
}
