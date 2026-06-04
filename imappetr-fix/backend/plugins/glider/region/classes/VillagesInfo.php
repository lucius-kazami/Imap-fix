<?php

namespace Glider\Region\Classes;
use Glider\Region\Models\Vilage;
use October\Rain\Support\Collection;
use Response;

class VillagesInfo
{
    //private string $body = '';
    private $body = '';
    
    public function getAllInformationAboutVillage()
    {
        $info = Vilage::all();
        $idx = 0;
        $features = [];
        
        foreach ($info as $vilage) {
            if (empty($vilage->coordinate)) { continue; }

            //dd($vilage->belongsToMany['ams']['pivot'][0]);

            $body = "<h3 class='menuH3' style='font-size: 18px;'>Подключения:</h3>";
            if ($vilage->providers->count()) {
            //     $body .= $vilage->providers->map(fn($item) => "<p class='menuText'>$item->title</p>")->join(',  <br>');
            $body .= $vilage->providers->map(function ($item) {
                return "<p class='menuText' style='font-size: 18px;'>$item->title</p>";
            })->join(',  <br>');
            } else {
                $body .= "<p class='menuText' style='font-size: 18px;'>Нет подключений</p>";
            }

            // $body .= "<hr />";

            $body .= "<h3 class='menuH3' style='font-size: 18px;'>Район:</h3>";
            $body .= "<p class='menuText' style='font-size: 18px;'>" . $vilage->region->title . "</p>";

            if ($vilage->history) {
                // $body .= "<hr />";
                $body .= "<h3 class='menuH3' style='font-size: 18px;'>История подключений:</h3>";
                $body .= "<p class='menuText' style='font-size: 18px;'>" . strip_tags($vilage->history) . "</p>";
            }

            if ($vilage->toponimika) {
                // $body .= "<hr />";
                $body .= "<h3 class='menuH3' style='font-size: 18px;'>Топонимика:</h3>";
                $body .= "<p class='menuText' style='font-size: 18px;'>" . strip_tags($vilage->toponimika) . "</p>";
            }

            // $body .= "<hr />";

            $body .= "<h3 class='menuH3' style='font-size: 18px;'>Население:</h3>";
            $body .= "<p class='menuText' style='font-size: 18px;'>$vilage->population человек</p>";
            $body .= "<br>";

            if ($vilage->ams->count()) {
                // $body .= "<hr />";
                $body .= "<h3 class='menuH3' style='font-size: 18px;'>АМС:</h3>";
                //$body .= $vilage->ams->map(fn($item) => "<p class='menuText'>$item->title</p>")->join(', ');
                $body .= $vilage->ams->map(function ($item) {
                    //return "<p class='menuText'>$item->title</p>";
                    //dd($item->getOriginal('pivot_height'));
                    return "<p class='menuText' style='font-size: 18px;'>{$item->title}, высота: {$item->getOriginal('pivot_height')} метров</p>";
                })->join(", <br>");
            }

            if ($vilage->comment) {
                // $body .= "<hr />";
                $body .= "<h3 class='menuH3' style='font-size: 18px;'>Комментарии:</h3>";
                $body .= "<p class='menuText' style='font-size: 18px;'>" . strip_tags($vilage->comment) . "</p>";
                // $body .= "<hr />";
            }

            $body .= $this->newPlans($body, $vilage->plans, $vilage->facts, "2022");
            $body .= $this->newPlans($body, $vilage->plans2023, $vilage->facts2023, "2023");
            $body .= $this->newPlans($body, $vilage->plans2024, $vilage->facts2024, "2024");

            //$typeConnects = $vilage->providers->map(fn($item) => $item->communication->title);
            $typeConnects = $vilage->providers->map(function ($item) {
                return $item->communication->title;
            });

            // if ($vilage->facts->count() ) {
            // dd($vilage->facts); 
            // //dd($vilage->plans);
            // }

            $features[] = (object)[
                'id' => $idx,
                'type' => 'Feature',
                'region' => $vilage->region->title,
                'geometry' => [
                    'type' => 'Point',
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
                    'plans2024' => $vilage->plans2024->map(function ($item) {
                        return $item->title;
                    }),

                    'people' => $vilage->population,
                    //'providers' => $vilage->providers->count() == 0 ? ['Нет подключений'] : $vilage->providers->map(fn($item) => $item->title),
                    'providers' => $vilage->providers->count() == 0 ? ['Нет подключений'] : $vilage->providers->map(function ($item) {
                        return $item->title;
                    }),
                
                ],
                'options' => [ "preset" => $this->villageColor($typeConnects->count()) ],
            ];
            $idx++;
        }


        $geoJson = (object)[
            'type' => "FeatureCollection",
            'features' => $features
        ];

        return Response::json($geoJson);
    }

    public function newPlans($body, $plans, $facts, $year) {

        if ($plans->count() || $facts->count()) {
            $final = '';

            // $final .= "<hr />";
            $final .= "<h3  class='menuH3' style='font-size: 18px;'>План $year:</h3>";


            $newFacts = $facts->pluck('id')->toArray();
            $newFactsСollection = collect($newFacts);
            $plans = $plans->filter(function ($item) use ($newFacts) {
                return !in_array($item->id, $newFacts);
            });


            //$final .= $plans->map(fn($item) => "<p class='menuText'>$item->title запланированно</p>")->join(', <br>');
            $final .= $plans->map(function ($item) { 
                return "<p class='menuText' style='font-size: 18px;'>$item->title запланированно</p>";
            })->join(', <br>');
            $final .= ('<br>');
            //$final .= $facts->map(fn($item) => "<p class='menuText'>$item->title выполнено</p>")->join(', <br>');
            // $final .= $newFactsСollection->map(function ($item) {
            //     foreach($items as $item){
            //         return "<p class='menuText'>$items->title выполнено</p>";
            //     }
                
                 
            //     // return "<p class='menuText'>$item->title выполнено</p>";
            // })->join(', <br>');

            $final .= $newFactsСollection->map(function ($factId) use ($facts) {
                $fact = $facts->where('id', $factId)->first(); // Find the corresponding fact using the ID
                if ($fact) {
                    return "<p class='menuText' style='font-size: 18px;'>$fact->title выполнено</p>";
                }
                return ''; // Return empty string if no corresponding fact is found
            })->join(', <br>');


            return $final;
        }
    }

    protected function proccessGeo($coordinate)
    {
        $resultArray = '';
        $coordinatesArray = explode(';', $coordinate);
        foreach ($coordinatesArray as $item) {
            $itemCoordinate = explode(',', $item);
            if (count($itemCoordinate) != 2) {
                continue;
            }

            $resultArray = [
                floatval(trim($itemCoordinate[0])),
                floatval(trim($itemCoordinate[1]))
            ];
        }

        return $resultArray;
    }

    public function villageColor($providersCount) {
        if ($providersCount >= 10) { return "islands#yellowCircleDotIconWithCaption"; }
        elseif ($providersCount >= 7 && $providersCount <= 9) {  return "islands#violetCircleDotIconWithCaption"; }
        elseif ($providersCount >= 4 && $providersCount <= 6) {  return "islands#greenCircleDotIconWithCaption"; }
        elseif ($providersCount >= 2 && $providersCount <= 3) { return "islands#blueCircleDotIconWithCaption"; }
        elseif ($providersCount == 1) { return "islands#lightBlueCircleDotIconWithCaption"; }
        else {  return "islands#grayCircleDotIconWithCaption"; }
    }
}
