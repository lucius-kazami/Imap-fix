<?php namespace Glider\Region\Components;

use Cms\Classes\ComponentBase;
use Glider\Region\Models\Region;
use Glider\Region\Models\Vilage;

class RegionList extends ComponentBase
{
    public $regions;

    public function componentDetails()
    {
        return [
            'name'        => 'Список районов',
            'description' => 'Выводится список районов'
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

    public function getRegions()
    {
        return $this->regions;
    }

    protected function prepareVars()
    {
        $region_id=post('region', $default = false);

        if ($region_id) {
            $this->regions = Region::where('id', $region_id)->get();
        }

        else {
            $this->regions = Region::get();
        }
        $this->page['regions'] = $this->regions;
        //dd($this->regions);
    }
}
