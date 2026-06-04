<?php

namespace Glider\Region\Classes;

use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;
use Backend\Facades\BackendAuth; // Добавлено для работы с сессией

class BackendUserInfo
{
    public function checkUser()
    {
        
        // Получаем пользователя через сессию (нужно, чтобы в routes.php был middleware 'web')
        $backUser = BackendAuth::getUser();

        if ($backUser) {
            $responseData = [
                'backUserIsLoggedIn' => true,
                'backUser' => [
                    'id' => $backUser->id,
                    'first_name' => $backUser->first_name,
                    'last_name' => $backUser->last_name,
                    'email' => $backUser->email,
                    'role_id' => $backUser->role_id,
                ],
            ];

            return response()->json($responseData)
                // ВАЖНО: порт 12002, так как фронт в Docker на нем
                ->header('Access-Control-Allow-Origin', 'http://127.0.0.1:12002')
                ->header('Access-Control-Allow-Credentials', 'true')
                ->header('Access-Control-Allow-Methods', 'GET, POST, OPTIONS');
        }

        // Если не залогинен, возвращаем 401 вместо Redirect, чтобы Axios не падал
        return response()->json(['backUserIsLoggedIn' => false], 401)
            ->header('Access-Control-Allow-Origin', 'http://127.0.0.1:12002')
            ->header('Access-Control-Allow-Credentials', 'true');


        /* --- ЗАКОММЕНТИРОВАННЫЙ СТАРЫЙ КОД ---
        try {
            $token = Request::cookie('admin_auth');

            if (!$token) {
                return Redirect::to(env('BACKEND_URL', 'http://127.0.0.1:8000'));
            }

            $backUser = \Backend\Facades\BackendAuth::getUser();

            $responseData = [
                'backUserIsLoggedIn' => true,
                'backUser' => $backUser,
            ];
            
            if($backUser){
                return response()->json($responseData)
                ->header('Access-Control-Allow-Origin', 'http://127.0.0.1:8080/')
                ->header('Access-Control-Allow-Credentials', 'true');
            } else return response()->json(['error' => 'Invalid token'], 401);

        } catch (JWTException $e) {
            return response()->json(['error' => 'Invalid token'], 401);
        }
        --- КОНЕЦ СТАРОГО КОДА --- */
    }
}







// public function checkUser() {
    //     $user = \Backend\Facades\BackendAuth::getUser();
    //     dd($user);
    //     if ($user) {
    //         return response()->json($user->email);
    //     } else {
    //         return [];
    //     }
    // }

// public function checkUser() {
    //     $user = \Backend\Facades\BackendAuth::getUser();
    //     //dd($user);
    //     if ($user) {
    //         return response()->json($user->email);
    //     } else {
    //         return [];
    //     }
    // }


    //$backUserEmail = $backUser->email;

    // if ($backUserIsLoggedIn) {
    //     setcookie(
    //         'backUserIsLoggedIn', 
    //         'true', 
    //         time() + 3600, 
    //         '/', 
    //         'http://localhost:8080/', 
    //         false, true
    //     );
    // } else {
    //     setcookie(
    //         'backUserIsLoggedIn', 
    //         'false', 
    //         time() - 3600, 
    //         '/', 
    //         'http://localhost:8080/', 
    //         false, true
    //     );
    // }