<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Club;
use App\Models\Comment;
use App\Models\University;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    //
    public function index(){

        return view('activities.index', [
            'activities' => Activity::with('club.university')->latest()->filter(request([
                'search',
                'club',
                'university'
            ]))->paginate(6)->withQueryString(),
            'clubs' => Club::get(),
            'universities' => University::get(),
        ]);
    }

    public function show(Activity $activity){
        return view('activities.show' , [
            'activity' => $activity,
            'comments' =>  $activity->comments
        ]);
    }
}
