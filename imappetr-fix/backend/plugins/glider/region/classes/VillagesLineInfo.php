<?php
namespace Glider\Region\Classes;
use Glider\Region\Models\VillagesLine;
use October\Rain\Support\Collection;
use Response;

class VillagesLineInfo
{
    //private string $body = '';
    private $body = '';

    public function getAllInformationAboutVillagesLine()
    {
        $info = VillagesLine::all();
        $idx = 0;
        $features = [];

        foreach ($info as $vilage) {
            if (empty($vilage->coordinate)) {
                continue;
            }

            $body = "<h3 class='menuH3' style='font-size: 18px;'>Подключения:</h3>";
            if ($vilage->providers->count()) {
                //$body .= $vilage->providers->map(fn($item) => "<p class='menuText'>$item->title</p>")->join(',  <br>');
            $body .= $vilage->providers->map(function ($item) {
                return "<p class='menuText' style='font-size: 18px;'>$item->title</p>";
            })->join(',  <br>');
            } else {
                $body .= "<p class='menuText' style='font-size: 18px;'>Нет подключений</p>";
            }

            $body .= "<hr />";

            $body .= "<h3 class='menuH3' style='font-size: 18px;'>Район:</h3>";
            $body .= "<p class='menuText' style='font-size: 18px;'>" . $vilage->region->title . "</p>";

            // if ($vilage->history) {
            //     $body .= "<hr />";
            //     $body .= "<h3 class='menuH3' style='font-size: 18px;'>История подключений:</h3>";
            //     $body .= "<p class='menuText' style='font-size: 18px;'>$vilage->history</p>";
            //     $body .= "<p class='menuText' style='font-size: 18px;'>$vilage->toponimika</p>";
            // }

            // $body .= "<hr />";

            // $body .= "<h3 class='menuH3' style='font-size: 18px;'>Население:</h3>";
            // $body .= "<p class='menuText' style='font-size: 18px;'>$vilage->population человек</p>";

            // if ($vilage->ams->count()) {
            //     $body .= "<hr />";
            //     $body .= "<h3 class='menuH3' style='font-size: 18px;'>АМС:</h3>";
            //     //$body .= $vilage->ams->map(fn($item) => "<p class='menuText'>$item->title</p>")->join(', ');
            //     $body .= $vilage->ams->map(function ($item) {
            //         return "<p class='menuText' style='font-size: 18px;'>$item->title</p>";
            //     })->join(', ');
            // }


            // $body .= $this->newPlans($body, $vilage->plans, $vilage->facts, "2022");
            // $body .= $this->newPlans($body, $vilage->plans2023, $vilage->facts2023, "2023");


            //$typeConnects = $vilage->providers->map(fn($item) => $item->communication->title);
            $typeConnects = $vilage->providers->map(function ($item) {
                return $item->communication->title;
            });

//            dd($info);
            $features[] = (object) [
                'id' => 6000+$idx,
                'type' => 'Feature',
                'options' => [
                    'strokeWidth' => 4,
                    'strokeColor'=> $vilage->color ? $vilage->color : '#00ffff',
                    'opacity'=> 0.5,
                    'zIndex' => 1500
                ],
                'region' => $vilage->region->title,
                'geometry' => [
                    'type' => 'LineString',
                    // 'coordinates' => json_decode($vilage->coordinate),
                    'coordinates' => $this->proccessGeo($vilage->coordinate),
                ],
                'properties' => (object)[
                    'hintContent' => $vilage->name,
                    'iconCaption' => $vilage->name,
                    'balloonContentHeader' => $vilage->name,
                    'balloonContentBody' => $body,
                    'balloonContentFooter' => $vilage->kato,
                    'typeConnect' => $typeConnects->count() == 0 ? ['Нет подключений'] : $typeConnects,
                    //'ams' => $vilage->ams->map(fn($item) => $item->title),
                    //'plans' => $vilage->plans->map(fn($item) => $item->title)->toArray(),
                    //'plans2023' => $vilage->plans2023->map(fn($item) => $item->title)->toArray(),
                    'ams' => $vilage->ams->map(function ($item) {
                        return $item->title;
                    }),
                    'plans' => $vilage->plans->map(function ($item) {
                        return $item->title;
                    }),
                    'plans2023' => $vilage->plans2023->map(function ($item) {
                        return $item->title;
                    }),

                    'people' => $vilage->population,
                    //'providers' => $vilage->providers->count() == 0 ? ['Нет подключений'] : $vilage->providers->map(fn($item) => $item->title),
                    'providers' => $vilage->providers->count() == 0 ? ['Нет подключений'] : $vilage->providers->map(function ($item) {
                        return $item->title;
                    }),
                ],
            ];
            $idx++;
        }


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

    // public function newPlans($body, $plans, $facts, $year) {

    //     if ($plans->count() || $facts->count()) {
    //         $final = '';

    //         $final .= "<hr />";
    //         $final .= "<h3 style='font-size: 18px;' class='menuH3'>План $year:</h3>";


    //         $newFacts = $facts->pluck('id')->toArray();
    //         $plans = $plans->filter(function ($item) use ($newFacts) {
    //             return !in_array($item->id, $newFacts);
    //         });

    //         //$final .= $plans->map(fn($item) => "<p class='menuText'>$item->title запланированно</p>")->join(', <br>');
    //         //$final .= ('<br>');
    //         //$final .= $facts->map(fn($item) => "<p class='menuText'>$item->title выполнено</p>")->join(', <br>');

    //         $final .= $plans->map(function ($item) { 
    //             return "<p class='menuText' style='font-size: 18px;'>$item->title запланированно</p>";
    //         })->join(', <br>');
    //         $final .= ('<br>');
    //         $final .= $plans->map(function ($item) { 
    //             return "<p class='menuText' style='font-size: 18px;'>$item->title выполнено</p>";
    //         })->join(', <br>');

    //         return $final;
    //     }
    // }


}
