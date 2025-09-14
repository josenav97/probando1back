<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Services\AdminVisionService;
use App\Models\EventDraft;
use Illuminate\Support\Str;
use Carbon\Carbon;

class AIDraftController extends Controller
{
    public function form()
    {
        return view('admin.ai.upload');
    }

    public function upload(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:4096',
        ]);

        $path = $request->file('image')->store('drafts', 'public');
        $fullPath = storage_path('app/public/' . $path);

        $result = AdminVisionService::analyzeAndExtractText($fullPath);

        if (!$result['safe']) {
            return back()->withErrors(['image' => '⚠️ Inappropriate content detected: ' . $result['reason']]);
        }

        $text = $result['text'] ?? 'No text detected.';
        $title = Str::limit(trim(explode("\n", $text)[0] ?? 'Untitled'), 50);

        // Simulación: fecha de mañana (puedes mejorar con regex)
        $start = Carbon::now()->addDays(1)->setTime(18, 0);
        $end = Carbon::now()->addDays(1)->setTime(21, 0);

        $draft = EventDraft::create([
            'user_id' => 538, // Activit.Creations
            'title' => $title,
            'description' => $text,
            'event_start_date_time' => $start,
            'event_end_date_time' => $end,
            'image_path' => $path,
            'status' => 'pending',
        ]);

        return redirect()->route('ai.drafts.index')->with('success', '✅ Draft created from image.');
    }

    public function index()
    {
        $drafts = EventDraft::latest()->get();
        return view('admin.ai.drafts', compact('drafts'));
    }

    public function accept($id)
    {
        $draft = EventDraft::findOrFail($id);

        // Aquí puedes usar tu lógica de Event::create(...)
        // Por ahora solo simula que se ha aceptado
        $draft->status = 'accepted';
        $draft->save();

        return back()->with('success', '✅ Draft accepted and ready to publish manually.');
    }
}
