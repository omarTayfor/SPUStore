<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SimpleSearchController extends Controller
{
    public function getModels($brandId)
    {
        try {
            $models = DB::table("car_models")
                ->where("brand_id", $brandId)
                ->select("id", "name")
                ->orderBy("name")
                ->get();
            
            return response()->json($models);
        } catch (\Exception $e) {
            return response()->json(["error" => "Failed to load models"], 500);
        }
    }
    
    public function getCategories()
    {
        try {
            $categories = DB::table("categories")
                ->where("is_active", true)
                ->select("id", "name")
                ->orderBy("name")
                ->get();
            
            return response()->json($categories);
        } catch (\Exception $e) {
            return response()->json(["error" => "Failed to load categories"], 500);
        }
    }
}