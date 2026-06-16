<?php
namespace Glider\Region\Components;
use Cms\Classes\ComponentBase;
use Glider\Region\Models\Region;
use Glider\Region\Models\TypeProvider;
use Glider\Region\Models\Vilage;
use Illuminate\Support\Facades\Session;
use October\Rain\Database\Collection;

class Map extends ComponentBase
{
    public $regions;
    public $vilages;
    public $persons;
    public $monuments;
    public function componentDetails()
    {
        return [
            'name'        => 'Map',
            'description' => 'No description provided yet...'
        ];
    }
    public function onRun()
    {
        $this->getObjects();
    }
    public function getObjects()
    {
        try {

            $regions = Region::all();
            $vilages = Vilage::all();
            $region_model = new Region;
            $region_id = post('region', false);
            $vilage_id = post('vilage', false);
            $this->page['type_map'] = $type_map = Session::get('type_map', 'default');

            if ($region_id) {
                $regions = $region_model->select('id', 'coordinates', 'title')
                    ->where('id', $region_id)
                    ->where('coordinates', '<>', '')->get();
                $vilages = Vilage::where('region_id', $region_id)->get();
            } elseif ($vilage_id) {
                $regions = $region_model->select('id', 'coordinates', 'title')
                    ->where('id', Vilage::find($vilage_id)->region_id)
                    ->where('coordinates', '<>', '')->get();
            }


            if ($connection_id = post('connection', $default = false)) {
//                   dd($connection_id);
                   $this->page['connection_id'] = $connection_id;
                    if ($region_id = post('region', false)) {
                        $vilages = TypeProvider::find($connection_id)->vilages()->where('region_id', $region_id)->get();
                    } else {
                        $vilages = TypeProvider::find($connection_id)->vilages;
                    }

                $regions = collect([]);
                foreach ($vilages as $vilage) {
                    $regions->push($vilage->region->id);
                }
                $regions = $region_model->select('id', 'coordinates', 'title')->where('coordinates', '<>', '')
                    ->whereIn('id', $regions->toArray())
                    ->get();
            }

            if ($connection_id === "0") {
                $vilages = Vilage::doesntHave('providers');
                if ($region_id) {
                    $vilages->where('region_id', $region_id);
                }
                $vilages = $vilages->get();
            }


            $cnt = 0;
            foreach ($regions as $region) {
                $tempCoord = explode(';', $region->coordinates);
                $resCoord = '[';
                foreach ($tempCoord as $tcoord) {
                    $tempt = explode(',', $tcoord);
                    if (isset($tempt[0]) && isset($tempt[1])) {
                        $resCoord .= '[' . trim($tempt[0]) . ', ' . trim($tempt[1]) . '], ';
                    }
                }
                $resCoord = substr($resCoord, 0, -2);
                $resCoord .= ']';
                $temp = [
                    'id' => $cnt++,
                    'id_db' => 'reg_' . $region->id,
                    'coordinates' => $region->coordinates,
                    'name' => $region->title,
                ];

                $this->regions[] = $temp;
            }
            $this->page['regionsCoord'] = $this->regions;

            $population = post('population', 'none');
            Session::put('population', $population);
            $vilages = $vilages->filter(function ($item) use($population) {
                if ($population == "none") return true;
                if ($population == "more250") return $item->population >= 250;
                if ($population == "less250") return $item->population < 250;

            });
            foreach ($vilages as $vilage) {
                if (!empty($vilage->coordinate)) {

                    if ($type_map == 'default' || ($type_map == 'ams' && $vilage->ams->count()) ) {

                        $this->vilages[] = [
                            'id' => $cnt++,
                            'id_db' => 'vil_' . $vilage->id,
                            'coordinates' => $vilage->coordinate,
                            'name' => $vilage->name,
                            'icon' => $this->getVilageIcon($vilage->id),
                            'ams' => $vilage->ams
                        ];
                    }

                    if ($type_map == 'plan' && $vilage->plans->count()) {
                        $this->vilages[] = [
                            'id' => $cnt++,
                            'id_db' => 'vil_' . $vilage->id,
                            'coordinates' => $vilage->coordinate,
                            'name' => $vilage->name,
                            'icon' => $this->getVilagePlanIcon($vilage),
//                            'ams' => $vilage->ams
                        ];
                    }
//                    dd($type_map, $this->vilages);
                }
            }

            $this->page['vilagesCoord'] = $this->vilages;
        } catch (\Exception $e) {
            //dd($e->getMessage(), $e->getLine());
        }

    }

    private function getVilagePlanIcon($vilage)
    {
        /** @var array $plans */
        $plans = $vilage->plans->map(function ($item) {
            return $item->id;
        })->toArray();
        $facts = $vilage->facts->map(function ($item) {
            return $item->id;
        })->toArray();
        
        if (!count($plans)) {
            return '';
        }

        $result = '';

        if (count($plans) == count($facts)) {
            $result = 'green';
        } elseif (count($facts) == 0) {
            $result = 'red';
        } else {
            $result = 'orange';
        }

        return $result;
    }

    private function getVilageIcon($vilage_id) {

        $vilage = Vilage::find($vilage_id);

           $icons = [
            '1' => '1',//3g/4g
            '2' => '2',//ВОЛС/ADSL
            '3' => '3',//Спутник/Радио
            '4' => '4',//2g
            '12' => '12',
            '13' => '13',
            '23' => '23',

            '24' => '24',//
            '234'  => '234',//
            '34' => '34', //

            '123' => '123',


            '0' => '0'
        ];
        $providers = $vilage->providers;
        if ($providers->count() == 0) return $icons['0'];
        $ind = $this->get3g4g($vilage) . $this->getVolsAdsl($vilage) . $this->getCdmaSat($vilage) . $this->get2G($vilage);
        return isset($icons[$ind]) ? $icons[$ind] : '';



    }

    private function get2G(Vilage $vilage)
    {
        if ($this->get3g4g($vilage) === '') {
            return $vilage->providers->filter(function ($item) {
                return (
                    $item->id == 12
                    || $item->id == 15
                    || $item->id == 18
                );
            })->count() > 0 ? 4 : '';
        } else {
            return '';
        }
    }

    private function get3g4g(Vilage $vilage)
    {
        return $vilage->providers->filter(function ($item) {
            return $item->id == 16
                || $item->id == 10
                || $item->id == 14
                || $item->id == 11
                || $item->id == 13
                || $item->id == 17;
        })->count() > 0 ? 1 : '';
    }
    private function getVolsAdsl(Vilage $vilage)
    {
        return $vilage->providers->filter(function ($item) {
            return $item->id == 2 or $item->id == 3;
        })->count() > 0 ? 2 : '';
    }
    private function getCdmaSat(Vilage $vilage)
    {
        return $vilage->providers->filter(function ($item) {
            return $item->id == 4 or $item->id == 5;
        })->count() > 0 ? 3 : '';
    }
    public function defineProperties()
    {
        return [];
    }
}
