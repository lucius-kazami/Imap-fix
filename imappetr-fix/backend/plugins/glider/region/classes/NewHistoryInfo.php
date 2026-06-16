<?php

namespace Glider\Region\Classes;
use Glider\Region\Models\Newhistory;
use Response;
use Exception;

class NewHistoryInfo {
    public function getNewHistory() {
        try {
            // $newHistory = Newhistory::all()->sortKeys('1','1');
            $newHistory = Newhistory::orderBy('name', 'asc')->get();
            // dd($newHistory);
           
            foreach ($newHistory as $history) {
              $description = $history->description; 
              $history->description = strip_tags($description); 
              $history->save(); 
            }
            $result = $newHistory->toArray();
            
        } catch (\Exception $e) {
           $result = ['error' => $e->getMessage()];
        } finally {
            return Response::json($result);
        }
    }
}