<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use App\Models\CmsBanner;

class WebsiteController extends Controller
{
    public function index()
    {
        $banners = Cache::remember('home_active_banners', 600, function () {
            return CmsBanner::where('status', 1)
                ->latest()
                ->get();
        });

        return view('home.index', compact(
            'banners'
        ));
    }
}
