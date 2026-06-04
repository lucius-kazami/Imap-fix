<?php

namespace Glider\Region\Classes;
use Glider\Region\Models\Paintline;
use Response;
use Exception;

class LineInfo {

    private $body = '';

    public function getPaintLine() {
        $info = Paintline::all();
        $idx = 0;
        $features = [];
        
        foreach ($info as $lines) {
            if (empty($lines->line)) {
                continue;
            }

            $body = "<h3 class='menuH3' style='font-size: 18px;'>Описание:</h3>";
            
            // $body .= "<p class='menuText' style='font-size: 18px;'>$lines->description</p>";
            if ($lines->description) {
                $description = strip_tags($lines->description); // Удаляем HTML обёртку
                $body .= "<p class='menuText' style='font-size: 18px;'>$description</p>";
            } else {
                $body .= "<p class='menuText' style='font-size: 18px;'>Нет описания.</p>";
            }
            

            // if ($lines->description) {
            // $body = "<p class='menuText' style='font-size: 18px;'>" . $lines->description . "</p>";
            // } else {
            //     $body .= "<p class='menuText' style='font-size: 18px;'>Нет описания.</p>";
            // }
            
            // dd($body);
            // dd($lines->line);
            
            $features[] = (object) [
                'id' => 5000+$idx,
                'type' => 'Feature',
                'options' => [
                    'strokeWidth' => 4,
                    'strokeColor'=> $lines->color,
                    'opacity'=> 0.5,
                    'zIndex' => 1500
                ],               
                'geometry' => [
                    'type' => 'LineString',
                    // 'coordinates' => json_decode($lines->line),
                    'coordinates' => $this->proccessGeo($lines->line),
                ],
                'properties' => (object) [
                    'balloonContentHeader' => $lines->title,
                    'balloonContentBody' => $body,
                    'hintContent' => $lines->title,
                ],
            ];
            $idx++;
        
        }  
        
        // dd($lines);
        $geoJson = (object)[
            'type' => "FeatureCollection",
            'features' => $features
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



// namespace Glider\Region\Classes;
// use Glider\Region\Models\Paintline;
// use Response;
// use Exception;

// class LineInfo {

//     private $body = '';

//     public function getPaintLine() {
//         $info = Paintline::all();   


//         // $body = "<p class='menuText' style='font-size: 18px;'>$lines->description</p>";
//             $geoJson = (object) [
//             'type' => "FeatureCollection",
//             'features' => $info->map(function ($info, $idx) {
//                     return (object)[
//                         'id' => $idx, // 'id' => 5000+$idx,
//                         'options' => [
//                             'strokeWidth' => 4,
//                             'strokeColor'=> $info->color,
//                             'opacity'=> 0.5,
//                             'zIndex' => 1500
//                         ],
//                         'type' => 'Feature',
//                         'geometry' => [
//                             'type' => 'LineString',
//                             'coordinates' => json_decode($info->line),
//                         ],
//                         'properties' => (object) [
//                         'balloonContentHeader' => $info->title,
//                         'balloonContentBody' => "<div style='font-size: 18px;'> $info->description </div>",
//                         'hintContent' => $info->title,
//                         ],
//                     ];
//                 })->toArray(),
//         ];
//         return Response::json($geoJson);
//     }
// }

