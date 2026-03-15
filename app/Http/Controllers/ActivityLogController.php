<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ActivityLog; // Import the model
use Illuminate\Database\Eloquent\Model;

class ActivityLogController extends Controller
{
    public function index()
    {
        $logs = ActivityLog::orderBy('created_at', 'desc')->get();
        return view('activity.index', ['logs' => $logs]);
    }


    public static function log($user, $activity, $description)
    {
        ActivityLog::create([
            'user' => $user,
            'activity' => $activity,
            'description' => $description
        ]);
    }
    public function login(Request $request)
{
    // login logic

    ActivityLogController::log(
        auth()->user()->name,
        "Login",
        "User logged into the system"
    );

    return redirect('/dashboard');
}
}
