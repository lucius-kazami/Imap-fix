<?php

namespace Glider\Region\Classes;
use Backend\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class Autentificate
{
    public function getMe(Request $request) {
        
        $usernameOrEmail = $request->input("login");
        $token = $request->input("token");
        
        $user = User::where("login", $usernameOrEmail)
            ->orWhere("email", $usernameOrEmail)
            ->first();

        if (!$user) {
            // User with the provided username/email not found
            return response()->json(["message" => "Invalid credentials"], 401);
        }

        if (Hash::check($token, $user->password)) {
            // пароли совпадают ...
            return response()->json($user->toArray(), 200);
        } else {
            // не совпадают
            return response()->json(["message" => "Invalid credentials"], 401);
        }

        // $token = $request->input("token");

        // $user = User::where("password", $token)->first()->toArray();

        // return $user;

    }

}
