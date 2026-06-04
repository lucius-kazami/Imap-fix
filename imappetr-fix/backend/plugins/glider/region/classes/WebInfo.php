<?php

namespace Glider\Region\Classes;
use Glider\Region\Models\Paintweb;
use Response;

class WebInfo {
    public function getPaintWeb() {

           $info = Paintweb::all();
           $geoJson = (object) [
            'type' => "FeatureCollection",
            'features' => $info->map(function ($info, $idx) {
                    return (object)[
                        'id' => $idx,  // 'id' => 10000+$idx,
                        'options' => [
                            'fillColor'=> $info->color,
                            'strokeColor'=> '#FF0000',
                            'opacity'=> 0.5,
                            'zIndex' => 999
                        ],
                        'type' => 'Feature',
                        'geometry' => [
                            'type' => 'Polygon',
//                            'fillRule' => 'evenOdd',
                            'coordinates' => [$this->proccessGeo($info->web)]
                        ],
                        'properties' => (object) [
                        'balloonContentHeader' => $info->title,
                        // 'balloonContentBody' => $info->description,
                        'balloonContentBody' => "<h3 class='menuH3' style='font-size: 18px;'>Описание:</h3><p class='popup-text' style='font-size: 18px;'>" . strip_tags($info->description) . "</p>",
                        'hintContent' => $info->title,
                        ],
                    ];
                })->toArray(),
        ];
        return Response::json($geoJson);
    }
    
    protected function proccessGeo($web)
    {
        $resultArray = [];
        $coordinatesArray = explode(';', $web);
        foreach ($coordinatesArray as $item) {
            $itemCoordinate = explode(',', $item);
            if (count($itemCoordinate) !=2) {
                continue;
            }

            $resultArray[] = [
                floatval(trim($itemCoordinate[0])),
                floatval(trim($itemCoordinate[1]))
            ];
        }

        return $resultArray;
    }
}

