<?php

namespace Glider\Region\Classes;
use Glider\Region\Models\TypeCommunication;
use Glider\Region\Models\TypeProvider;
use Glider\Region\Models\Ams;
use Glider\Region\Models\Plan;
use Response;
use Exception;

class InfoAboutConnections {
    public function getInfoAboutConnections() {

        $noConnect = [ 'title' => 'Нет подключений'];
        //$showAll = [ 'title' => 'Показать/Скрыть подключения' ];

        $allInfo = (object) [

            'TypeCommunication' => TypeCommunication::all()->push($noConnect)->pluck('title')->toArray(), // push($showAll)->
            'TypeProvider' => TypeProvider::all()->push($noConnect)->pluck('title')->toArray(),           // push($showAll)->
            //'Ams' => Ams::all()->map(fn($item) => $item->title),
            //'Plan' => Plan::all()->map(fn($item) => $item->title)
            'Ams' => Ams::all()->map(function ($item) {
                return $item->title;
            }),
            'Plan' => Plan::all()->map(function ($item) {
                return $item->title;
            })

        ];

    return Response::json($allInfo);
    }
}
