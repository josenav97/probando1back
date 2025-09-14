<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;      // ① importa Log


class ReportController extends Controller
{
    public function store(Request $request)
    {
        // ─── 1. Validación ───────────────────────────────────────────────
        $data = $request->validate([
            'event_id' => 'required|exists:events,id',
            'reason'   => 'required|in:Spam,Nudity,Harassment,Hate,Other',
            'details'  => 'nullable|string|max:2000',
        ]);

        // ─── 2. reporter_id (solo si la ruta está detrás de Sanctum) ─────
        //     Si /reports está fuera del middleware, comprueba que haya usuario
        if ($request->user()) {
            $data['reporter_id'] = $request->user()->id;
        }

        // ─── 3. Guardamos ────────────────────────────────────────────────
        $report = Report::create($data);

        // Log de depuración
        Log::info('REPORT RECEIVED', ['report' => $report->toArray()]);

        // ─── 4. Aviso por correo ─────────────────────────────────────────
        //*Mail::raw(
          /*  "New report #{$report->id}\nReason: {$report->reason}\nDetails: {$report->details}",
           /* fn ($msg) => $msg
              /* ->to('info@activit.me')
              / * ->subject('New Activit Report')
      /  );
        */
        return response()->json(['message' => 'Report received'], 201);
    }
    public function reportUser(Request $request)
        {
            $request->validate([
                'event_id' => 'required|exists:events,id',
                'reported_user_id' => 'required|exists:users,id',
                'reason' => 'required|string|max:255',
            ]);
        
            $reportingUser = $request->user(); // quien reporta
        
            // Guardar en tabla user_reports
            \DB::table('user_reports')->insert([
                'event_id' => $request->event_id,
                'reported_user_id' => $request->reported_user_id,
                'reported_by' => $reportingUser->id,
                'reason' => $request->reason,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        
            // Enviar correo al administrador
           /* Mail::raw(
            /*    "🔔 Nuevo reporte de usuario\n\nEvento ID: {$request->event_id}\nReportado: {$request->reported_user_id}\nPor: {$reportingUser->id}\nMotivo: {$request->reason}",
             /*   fn ($msg) => $msg
              /*      ->to('info@activit.me') // o admin@activit.me según tu config
                /*    ->subject('Reporte de usuario - Activit')
            /*);
            */
            return response()->json(['message' => 'User report sent successfully'], 201);
        }

}
