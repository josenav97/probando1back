<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\Event;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReportAdminController extends Controller
{
    /* list view */
    public function index()
    {
        $events = Report::where('status','pending')
            ->selectRaw('event_id, COUNT(*) as total')
            ->groupBy('event_id')
            ->with('event.user','event.location')
            ->get();

        return view('admin.reports.index', compact('events'));
    }

    /* detail */
    public function show(Event $event)
    {
        $reports = $event->reports()->with('reporter')->get();
        return view('admin.reports.show', 
compact('event','reports'));
    }

    /* keep event */
    public function keep(Event $event)
{
    // 1. Marca todos los reportes del evento como "resolved"
    $event->reports()->update(['status' => 'resolved']);

    // 2. Recorre cada reporte y envía un e-mail al reportero
    foreach ($event->reports as $report) {
        try {
            Mail::raw(
                "Hi {$report->reporter->name},\n\n"
              . "Your report for the activity “{$event->title}” (ID: {$event->id}) "
              . "has been reviewed and the activity will remain published.\n\n"
              . "Thank you for helping us keep Activit safe!",
                function ($m) use ($report) {
                    $m->to($report->reporter->email)
                      ->subject('Your report has been resolved');
                }
            );
        } catch (\Throwable $e) {
            // Si falla el envío, lo volcamos al log pero no interrumpe el flujo
            Log::error("Error al notificar al reportero {$report->reporter->email}: {$e->getMessage()}");
        }
    }

    // 3. Redirige de vuelta con un mensaje flash de éxito
    return back()->with('success', 'Event kept and reporters have been notified.');
}

    /* delete event */
    public function delete(Event $event)
    {
        $emails = $event->reports->pluck('reporter.email');

        DB::transaction(function() use ($event){
            $event->reports()->update(['status'=>'resolved']);
            $event->delete();
        });

        foreach($emails as $mail){
            Mail::raw("The activity you reported has been 
removed. Thanks!",
                fn($m)=>$m->to($mail)->subject('Report 
resolved'));
        }
        return redirect()->route('super.admin.reports.index')
                         ->with('ok','Event deleted');
    }
}

