<?php namespace Glider\Region\Components;

use Cms\Classes\ComponentBase;
use Glider\Region\Models\Region;
use Glider\Region\Models\TypeCommunication;
use Glider\Region\Models\TypeProvider;
use Glider\Region\Models\Vilage;
use Illuminate\Support\Facades\Session;

class Providers extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name'        => 'providers Component',
            'description' => 'No description provided yet...'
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
        $this->page['population'] = Session::get('population', 'none');
        $vilages_count = [];
        if ($region_id = post('region', false))
        {
            $this->page['region_id_help'] = post('region', 0);
            $this->page['connection_list'] = TypeProvider::whereHas('vilages', function ($query) use ($region_id) {
                $query->where('region_id', $region_id);
            })->get();

        }
        else {
            $this->page['connection_list'] = TypeProvider::with('vilages')->get();
        }
        foreach ($this->page['connection_list'] as $tprov) {
            $vilages_count[$tprov->id] =  TypeProvider::getCountVilages($tprov->id, $region_id);
        }
        $this->page['CountVilages'] = $vilages_count;
        $this->page['CountVilagesNoInternet'] = TypeProvider::noInet($region_id);

        $this->page['typeConnections'] = TypeCommunication::with('providers')->get();
        if ($connection_id = post('connection', $default = false))
        {
            $this->page['connection_id'] = $connection_id;
        }

    }

    public function onConnectionFilter()
    {
        $connection_id = post('connection');
        $regions = collect([]);
        if ($connection_id == 0)
        {
            $vilages = Vilage::doesntHave('providers')->get();
            if ($connection_id === "0") {
                $this->page['havent_pokr'] = true;
            }
        }
        else {

            $vilages = TypeProvider::find($connection_id)->with('vilages')->get()->first()->vilages;
            foreach ($vilages as $vilage)
            {
                try {


                    $regions->push($vilage->region->id);
                } catch (\Exception $e) {}
            }
        }

        $this->page['region_id_help'] = post('region', 0);
        $this->page['region_arr'] = $regions->toJson();
        $this->page['con_help'] = $connection_id;
    }
}
