<?php

namespace Glider\Region\Classes;
use Backend\Models\User;
use Glider\Region\Models\Microprovide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Response;
use BackendAuth;

class MicroProviders 
{
    public function getMicroProviders(Request $request) {

        $info = [];

        if ($request->id == 0) {
            $info = Microprovide::all();
        } else $info = Microprovide::where("user_id", $request->id)->get();

        ////////////////////////////////////////////////

        // $findUser = User::where('password', $request->token)->get();

        //dd($findUser[0]->attributes['role_id']);
        
        //dd($info[0]->attributes['user_id']);
        
        // dd($info);

        // if ($findUser[0]->attributes['role_id'] == 1 || $findUser[0]->attributes['role_id'] == 2) {
        //     $info = Microprovide::all();
        // } else $info = Microprovide::where("user_id", $findUser[0]->attributes['id'])->get();


        $geoJson = (object) [
        'type' => "FeatureCollection",
        'features' => $info->map(function ($info, $idx)  {

            $body = '';

            $body = "<h3 class='menuH3' style='font-size: 18px;'>Название организации:</h3>";
            $body .= "<p class='menuText' style='font-size: 18px;'>" . $info->first_name . "</p>";
            
            // $body .= "<hr />";
            
            $body .= "<h3 class='menuH3' style='font-size: 18px;'>Коментарий:</h3>";
            $body .= "<p class='menuText' style='font-size: 18px;'>" . $info->description . "</p>";
            
            // $body .= "<hr />";
            
            $body .= "<h3 class='menuH3' style='font-size: 18px;'>Провайдер:</h3>";
            $body .= "<p class='menuText' style='font-size: 18px;'>" . $info->provider . "</p>";
            
            // $body .= "<hr />";
            
            $body .= "<h3 class='menuH3' style='font-size: 18px;'>Количество абонентов:</h3>";
            $body .= "<p class='menuText' style='font-size: 18px;'>" . $info->abonents . "</p>";


            // $body = "<h2 class='menuH3'>Название организации</h2>";
            // $body .= "<p class='menuText'>" . $info->first_name . "</p>";
 
            // $body .= "<hr />";
            // // dd($info->first_name);

            // $body .= "<h2 class='menuH3'>Коментарий</h2>";
            // $body .= "<p class='menuText'>" . $info->description . "</p>";
 
            // $body .= "<hr />";
 
            // $body .= "<h2 class='menuH3'>Провайдер</h2>";
            // $body .= "<p class='menuText'>" . $info->provider . "</p>";
 
            // $body .= "<hr />";
 
            // $body .= "<h2 class='menuH3'>Количество абонентов</h2>";
            // $body .= "<p class='menuText'>" . $info->abonents . "</p>";

                return (object)[
                    'id' => $info->attributes['user_id'], // передали id микропровайдера // $idx,  //  'id' => 10000+$idx,
                    'first_name' => $info->attributes['first_name'],
                    'options' => [
                        'fillColor'=> $info->color,
                        'strokeColor'=> '#000000',
                        'opacity'=> 0.5,
                        'zIndex' => 999
                    ],
                    'type' => 'Feature',
                    'geometry' => [
                        'type' => 'Polygon',
 //                          'fillRule' => 'evenOdd',
                        'coordinates' => [$this->proccessGeo($info->web)]
                    ],
                    'properties' => (object) [
                        'balloonContentHeader' => $info->title,
                        'balloonContentBody' => $body,
                        'hintContent' => $info->title,
                        // 'userId' => $user->id,
                    ],
                ];
            })->toArray(),
        ];
        return Response::json($geoJson);
            //->header('Access-Control-Allow-Origin', 'http://127.0.0.1:8080/')
            //->header('Access-Control-Allow-Credentials', 'true')
            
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


        //$user = BackendAuth::getUser();
        // $role = $user->role_id;
        // $id = $user->id;
        // dd($id);

        // $info = [];
        // $role = \Backend\Facades\BackendAuth::getUser()->role;
        // //$backUser = \Backend\Facades\BackendAuth::getUser();
        // // $backendUserId = $backUser->original->id;
        // // $backendUserRole = $backUser->original->role_id;
        // dd($role);

                // $request->input('token');
        // if (
        //     //!$request->input('id')
        //    // $user->original->role_id == 1 || $user->original->role_id == 2
            
        // ) {
        //     $info = Microprovide::all();
        // }
        // else {
        //     $info = Microprovide::where(
        //         //"user_id", $request->input("id")
        //         "user_id", $user->original->id
        //         )->get();
        // }


        //$info = Microprovide::all();


            // public $id = 0;

    // public function setUserId(Request $request){
    //     dd($request->all());
    // }