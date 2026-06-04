<?php namespace Glider\Region\Components;

use Cms\Classes\ComponentBase;
use Glider\Region\Models\CategoryOfGenus;
use Glider\Region\Models\Habitat;


class ListAnimalCategory extends ComponentBase
{
    public $categories;

    public function componentDetails()
    {
        return [
            'name'        => 'Список категорий видов',
            'description' => 'Категории видов...'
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
        $this->categories = CategoryOfGenus::get();
        $this->page['listHabitat'] = Habitat::get();
        //dd(Habitat::get()->toArray());

        //dump($this->categories->toArray());
        //dd($this->categories);
        $this->page['listAnimalCategory'] = $this->categories;
    }

}

