<?php

Route::group(['prefix' => 'api/v1', 'middleware' => ['web']], function() {
    Route::get('/getAllRegions', 
    \Glider\Region\Classes\RegionsInfo::class . 
    '@getAllInformationAboutRegion');
    
    Route::get('/getAllVillages', 
    \Glider\Region\Classes\VillagesInfo::class . 
    '@getAllInformationAboutVillage');
    
    Route::get('/getAllNewHistory', 
    \Glider\Region\Classes\NewHistoryInfo::class . 
    '@getNewHistory');
    
    Route::get('/getPaintLine', 
    \Glider\Region\Classes\LineInfo::class . 
    '@getPaintLine');
    
    Route::get('/getPaintWeb', 
    \Glider\Region\Classes\WebInfo::class . 
    '@getPaintWeb');
    
    Route::get('/user', [
        'uses' => '\Glider\Region\Classes\BackendUserInfo@checkUser',
        //'middleware' => 'web','\Tymon\JWTAuth\Middleware\GetUserFromToken'
        //'middleware' => 
     ]);

    // Route::post('test', function (\Request $request) {
    //    return response()->json(('The test was successful'));
    // })->middleware('\Tymon\JWTAuth\Middleware\GetUserFromToken'); 
    

    Route::get('/InfoAboutConnections', 
    [\Glider\Region\Classes\InfoAboutConnections::class , 
    'getInfoAboutConnections']);
    
    Route::get('/getAllVillagesLine', 
    [\Glider\Region\Classes\VillagesLineInfo::class , 
    'getAllInformationAboutVillagesLine']);

    Route::get('/{lang}/places', 
    [\Glider\Region\Classes\ApiCompatibility::class, 
    'getPlaces']);

    Route::get('/{lang}/categories', 
    [\Glider\Region\Classes\ApiCompatibility::class, 
    'getCategories']);

    Route::get('/{lang}/locations', 
    [\Glider\Region\Classes\ApiCompatibility::class, 
    'getLocations']);

    Route::get('/{lang}/routes', 
    [\Glider\Region\Classes\ApiCompatibility::class, 
    'getRoutes']);

    Route::get('/getMicroProviders/{id}',   // ::post()
    \Glider\Region\Classes\MicroProviders::class . 
    '@getMicroProviders');
    
    // Route::get('/getMicroProviders/{token}',   // ::post()
    // \Glider\Region\Classes\MicroProviders::class . 
    // '@getMicroProviders');

    
    Route::post('/getMe', 
    \Glider\Region\Classes\Autentificate::class . 
    '@getMe');
});


