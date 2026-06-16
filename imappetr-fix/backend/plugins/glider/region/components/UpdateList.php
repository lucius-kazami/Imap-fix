<?php namespace Glider\Region\Components;

use Cms\Classes\ComponentBase;
use Glider\Region\Models\Vilage;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Response;

class UpdateList extends ComponentBase
{
    /**
     * @var string
     */
    public $updateList;

    public function componentDetails()
    {
        return [
            'name' => 'UpdateList Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onUpdatesList()
    {
        $temp = new Collection();
        $vilages = Vilage::all();

        $ams = Db::table('glider_region_vilage_ams')->whereNotNull('updated_at')->get();
        $plans = Db::table('glider_region_vilages_plans')->whereNotNull('updated_at')->get();
//        dd($ams->where('vilage_id', 1)->first());
        foreach ($vilages as $v) {

            $updated_at = $this->checkUpdatedAt($v, $ams, $plans);
            $temp->put($v->id, ['id' => $v->id, 'name' => $v->name, 'updated_at' => $updated_at]);
        }


//        dd($vilams, $vilprov);
        $this->updateList = $this->sortByUpdatedAt($temp)->slice(0, 20);;

//        dd($temp);
        return Response::json($this->updateList);
    }

    private function checkUpdatedAt($current, $ams, $plans){
        $temp=$current->updated_at;

        $id = $current->id;
        $amses = $ams->where('vilage_id', $id);
        foreach ($amses as $a) {
            $d = Carbon::parse($a->updated_at);
            if ($d > $temp) {
                $temp = $d;
            }

        }
        $vil_plans = $plans->where('vilage_id', $id);
        foreach ($vil_plans as $a) {
            $d = Carbon::parse($a->updated_at);
            if ($d > $temp) {
                $temp = $d;
            }
        }

        return $temp;
    }
    private function sortByUpdatedAt($collection){
//        dd($collection);
        return $collection->sortByDesc('updated_at');
    }
}
