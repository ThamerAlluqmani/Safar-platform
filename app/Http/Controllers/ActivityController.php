<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Club;
use App\Models\University;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    //
    public function index(){

        return view('general.index', [
            'activities' => Activity::latest()->filter(request([
                'search',
                'club',
                'university'
            ]))->get(),
            'clubs' => Club::get(),
            'universities' => University::get(),
        ]);
    }

    public function show(Activity $activity){
        return view('general.activity' , [
            'activity' => $activity
        ]);
    }
}
