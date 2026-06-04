<?php namespace Glider\Region\Components;

use Cms\Classes\ComponentBase;
use Glider\Region\Models\Region;

class DropdownRegionList extends ComponentBase
{
    public $regions;

    public function componentDetails()
    {
        return [
            'name'        => 'Выпадающий список районов',
            'description' => 'Список для фильтра'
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

        $this->regions = Region::get();
    }

    public function onRegionSelect(){
        $region =post('region', $default = '0');
        $reg = new Glider\Region\Models\Region;
        $res= $reg->where('id', $region)->first();         
        $this->page['jregion']  = $res->title;     
        
        $this->page['region_id_help'] = $region;
    }
}
