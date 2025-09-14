<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class UserReportController extends Controller
{
    public function index()
    {
        $reports = DB::table('user_reports')
            ->join('users', 'users.id', '=', 'user_reports.reported_user_id')
            ->select(
                'users.id as user_id',
                'users.fname',
                'users.email',
                DB::raw('COUNT(user_reports.id) as total_reports'),
                DB::raw('MIN(user_reports.created_at) as first_report'),
                DB::raw('MAX(user_reports.created_at) as last_report')
            )
            ->groupBy('users.id', 'users.fname', 'users.email')
            ->orderByDesc('last_report')
            ->get();
    
        return view('admin.user_reports.summary', compact('reports'));
    }      
    public function show($user_id)
    {
        $user = DB::table('users')->where('id', $user_id)->first();
    
        $reports = DB::table('user_reports')
            ->join('users as reporter', 'reporter.id', '=', 'user_reports.reported_by')
            ->join('events', 'events.id', '=', 'user_reports.event_id')
            ->select(
                'user_reports.*',
                'events.title as event_title',
                'reporter.fname as reporter_name',
                'reporter.email as reporter_email'
            )
            ->where('user_reports.reported_user_id', $user_id)
            ->orderByDesc('user_reports.created_at')
            ->get();
    
        return view('admin.user_reports.detail', compact('user', 'reports'));
    }       
    public function action($user_id, \Illuminate\Http\Request $request)
    {
        $decision = $request->input('decision'); // 'kept' o 'removed'
    
        DB::table('user_reports')
            ->where('reported_user_id', $user_id)
            ->whereNull('status') // solo si aún no se ha tomado acción
            ->update(['status' => $decision]);
    
        return redirect()
            ->route('super.admin.user-reports.index')
            ->with('success', "Action '$decision' recorded for user ID $user_id.");
    }


}
