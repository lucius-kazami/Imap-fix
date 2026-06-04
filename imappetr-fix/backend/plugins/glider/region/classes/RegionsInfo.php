<?php

namespace Glider\Region\Classes;

use Glider\Region\Models\Region;
use Response;

class RegionsInfo
{
    public function getAllInformationAboutRegion(){
        $info = Region::all();
        $geoJson = (object) [
            'type' => "FeatureCollection",
            'features' => $info->map(function ($info, $idx) {
                    return (object)[
                        'id' => $idx,
                        'options' => [
//                            'fillColor'=> '#255F06',
                            'strokeColor'=> '#255F06',
                            'opacity'=> 0.5
                        ],
                        'type' => 'Feature',
                        'geometry' => [
                            'type' => 'Polygon',
//                            'fillRule' => 'evenOdd',
                            'coordinates' => [$this->proccessGeo($info->coordinates)]
                        ],
                        'properties' => (object) [
                        'hintContent' => $info->title,
                        'description' => str_replace(array("\r", "\n"), '', strip_tags(html_entity_decode($info->description))),
                        'kato' => $info->kato,
                        ],
                    ];
                })->toArray(),
        ];
        return Response::json($geoJson);
    }

    protected function proccessGeo($coordinates)
    {
        $resultArray = [];
        $coordinatesArray = explode(';', $coordinates);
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

