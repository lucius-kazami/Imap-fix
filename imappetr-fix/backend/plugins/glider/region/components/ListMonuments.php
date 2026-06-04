<?php namespace Glider\Region\Components;

use Cms\Classes\ComponentBase;
use Glider\Region\Models\CategoriesOfMonument;
use Glider\Region\Models\Monument;
use Glider\Region\Models\Region;
use Glider\Region\Models\Vilage;

class ListMonuments extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name'        => 'Список достопремичательностей',
            'description' => 'No description provided yet...'
        ];
    }

    public function onRun()
    {
        $this->prepareVars();
    }

    protected function prepareVars()
    {

      //  $this->page['monumentCategories'] = CategoriesOfMonument::select('id', 'title')->with('monuments')->get()->toArray();
        //dd('h11i');
        $region_id = post('region', $default = false);
        $vilage_id = post('vilage', $default = false);
//        dd($vilage_id);
        if ($region_id || $vilage_id)
        {
            if (!$vilage_id) {
                $vilages = Vilage::where('region_id', $region_id)->get();

                $vilages_id = $vilages->pluck('id')->toArray();
            } else {
                $vilages_id[] = $vilage_id;
            }
            $monuments = Monument::with('category_of_monuments')
                ->with([
                'vilage' => function ($query) use($vilages_id){

                    $query ->whereIn('vilage_id', $vilages_id);
                    //dd($query->toSql(), implode(', ', $vilages_id));
                }
            ])
                ->get()
                ->filter(function ($el){
                    return  !$el->vilage->isEmpty();
                });
            //dd($monuments);

            $categories = CategoriesOfMonument::with(['monuments' => function($query) use ($monuments){
                $query->whereIn('id', $monuments->pluck('id')->toArray());

            }])->get()->filter(function ($el){
                return  !$el->monuments->isEmpty();
            });


            $this->page['monumentCategories'] = $categories->toArray();
        }
//        elseif ($vilage_id)
//        {
//            $vilages_model = new Vilage;
//            $monuments = $vilages_model
//                ->where('id', $vilage_id)
//                ->where('coordinate', '<>', '')->get();
//        }
        else
        {
            //dd(CategoriesOfMonument::select('id', 'title')->get()->toArray());
        //dd('hi');
            $this->page['monumentCategories'] = CategoriesOfMonument::select('id', 'title')->with('monuments')->get()->toArray();


        }
    }

    public function defineProperties()
    {
        return [];
    }
}
