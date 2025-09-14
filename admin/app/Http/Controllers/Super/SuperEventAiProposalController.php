<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EventAiProposal;
use App\Models\Event;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\EventImg;


class SuperEventAiProposalController extends Controller
{
    public function storePrompt(Request $request)
{
    $prompt = $request->input('prompt');

    if (!$prompt) {
        return back()->with('error', 'No se ha recibido ningún prompt.');
    }
    
    // 🔧 Limpieza automática del prompt antes de procesarlo
$prompt = preg_replace_callback('/\\\[ACTIVITY\s+(\d+)\\\]/i', function ($m) {
    return "[ACTIVITY {$m[1]}]";
}, $prompt);

$prompt = str_replace(['\\_', '\\:'], ['_', ':'], $prompt);

// Si no empieza con [ACTIVITY X], se lo añadimos
if (!preg_match('/^\[ACTIVITY\s+\d+\]/i', $prompt)) {
    $prompt = "[ACTIVITY 1]\n" . $prompt;
}


    $activities = preg_split('/\[ACTIVITY\s+\d+\]/i', $prompt, -1, PREG_SPLIT_NO_EMPTY);

    $totalInserted = 0;
    foreach ($activities as $block) {
        $lines = preg_split('/\r\n|\r|\n/', trim($block));
        $data = [];

        // Aceptamos campos en minúscula (formato Activit)
        $map = [
            'title' => 'title',
            'description' => 'description',
            'where' => 'where',
            'age' => 'age',
            'price' => 'price',
            'max_people' => 'max_people',
            'event_start_date_time' => 'event_start_date_time',
            'event_end_date_time' => 'event_end_date_time',
        ];

        foreach ($lines as $line) {
            if (strpos($line, ':') !== false) {
                [$key, $value] = explode(':', $line, 2);
                $key = trim(strtolower($key)); // lo pasamos a minúsculas
                $value = trim($value);
                if (isset($map[$key])) {
                    $data[$map[$key]] = $value;
                }
            }
        }

        // Validación mínima antes de insertar
        if (!isset($data['title'], $data['event_start_date_time'], $data['event_end_date_time'])) {
            \Log::warning('Actividad ignorada. Faltan campos obligatorios.', $data);
            continue;
        }

        EventAiProposal::create([
            'title' => $data['title'],
            'description' => $data['description'] ?? '',
            'where' => $data['where'] ?? '',
            'age' => $data['age'] ?? null,
            'price' => $data['price'] ?? 0,
            'max_people' => $data['max_people'] ?? 0,
            'event_start_date_time' => $data['event_start_date_time'],
            'event_end_date_time' => $data['event_end_date_time'],
            'status' => 0,
        ]);

        $totalInserted++;
    }

    if ($totalInserted === 0) {
        return back()->with('error', 'No se pudo extraer ninguna actividad del prompt. Revisa el formato.');
    }

    return redirect()->route('super.admin.event_ai_proposals.index')
        ->with('success', "Se procesaron correctamente {$totalInserted} actividades.");
}

    public function index()
    {
        $proposals = EventAiProposal::latest()->get();
        return view('admin.event_ai_proposals.index', compact('proposals'));
    }

  public function edit($id)
{
    $proposal = EventAiProposal::findOrFail($id);
    $locations = DB::table('cities')->select('id', 'city')->get();
    $users = DB::table('users')->select('id', 'fname')->orderBy('fname')->get();

    return view('admin.event_ai_proposals.edit', compact('proposal', 'locations', 'users'));
}

public function bulkDelete(Request $request)
{
    $ids = $request->input('selected');

    if (empty($ids) || !is_array($ids)) {
        return back()->with('error', 'No se seleccionó ninguna propuesta.');
    }

    EventAiProposal::whereIn('id', $ids)->delete();

    return redirect()->route('super.admin.event_ai_proposals.index')->with('success', 'Propuestas eliminadas correctamente.');
}


public function destroy($id)
{
    $proposal = \App\Models\EventAiProposal::findOrFail($id);
    $proposal->delete();

    return redirect()->route('super.admin.event_ai_proposals.index')
        ->with('success', 'Propuesta eliminada correctamente.');
}

public function uploadForm()
{
    return view('admin.event_ai_proposals.upload');
}


public function approve(Request $request, $id)
{
    \Log::info("🔵 Inicio aprobación para propuesta ID: $id");

    try {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'title' => 'required|string|max:55',
            'description' => 'nullable|string|max:590',
            'where' => 'nullable|string|max:40',
            'age' => [
    'nullable',
    'regex:/^([1-9][6-9]|[2-9][0-9])(-([1-9][6-9]|[2-9][0-9]))?$/',
],

'price' => [
    'nullable',
    'regex:/^\d{1,4}(-\d{1,4})?$/',
],

            'max_people' => 'required|integer|min:1',
            'location_id' => 'required|exists:cities,id',
            'event_start_date_time' => 'required|date',
            'event_end_date_time' => 'required|date|after_or_equal:event_start_date_time',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $proposal = EventAiProposal::findOrFail($id);
        \Log::info("📄 Propuesta encontrada: " . json_encode($proposal));

        $event = Event::create([
            'user_id' => $request->user_id,
            'title' => $request->title,
            'description' => $request->description ?? '',
            'where' => $request->where ?? '',
             'age' => $request->age ?? null, // ← guardar como texto "16-25"
            'price' => $request->price ?? null, // ← guardar como texto "0-15"
            'max_people' => $request->max_people ?? 0,
            'event_start_date_time' => $request->event_start_date_time,
            'event_end_date_time' => $request->event_end_date_time,
            'location_id' => $request->location_id,
            'status' => 1,
            'sent_at' => now(),
            'current_loc' => json_encode(['latitude' => '1', 'longitude' => '1']),
        ]);

        if (!$event) {
            \Log::error("❌ Fallo al crear el evento.");
            return redirect()->back()->with('error', 'No se pudo crear el evento.');
        }

        \Log::info("✅ Evento creado con ID: " . $event->id);

        // Guardar imágenes nuevas
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
    $directoryPath = base_path('../public/event/img');

    if (!file_exists($directoryPath)) {
        mkdir($directoryPath, 0755, true);
    }

    $webpName = 'event-' . uniqid() . '.webp';
    $webpFullPath = $directoryPath . '/' . $webpName;

    \Image::make($image)->encode('webp', 80)->save($webpFullPath);

    $imagePath = 'event/img/' . $webpName;

    EventImg::create([
        'event_id' => $event->id,
        'user_id' => $request->user_id,
        'image_path' => $imagePath,
    ]);
}
        }

        // Imágenes antiguas de la propuesta
        if (!empty($proposal->images)) {
            foreach ($proposal->images as $imagePath) {
                EventImg::create([
                    'event_id' => $event->id,
                    'user_id' => $request->user_id,
                    'image_path' => $imagePath,
                ]);
            }
        }

        // Eliminar la propuesta
        $proposal->delete();
        \Log::info("🗑️ Propuesta eliminada correctamente.");

        return redirect()->route('super.admin.event_ai_proposals.index')->with('success', 'Evento publicado con imágenes correctamente.');
    } catch (\Throwable $e) {
        \Log::error("❌ Error al aprobar propuesta: " . $e->getMessage());
        return redirect()->back()->with('error', 'Ocurrió un error: ' . $e->getMessage());
    }
}}



