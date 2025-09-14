<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Action;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\EventImg;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;




class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // ->where('event_end_date_time', '>=', $currentDate)
        try {
            $currentDate = Carbon::now()->subDay()->format('Y-m-d'); // Subtract one day and format as 'Y-m-d'
            $user = auth()->user();
            $currentDate = Carbon::now();
           $events = Event::with([
    'imgs',
    'city',
    'user',
    // Solo participantes válidos (like+accept) e incluye team_number
    'users' => function ($q) {
        $q->wherePivot('is_like', 1)
          ->wherePivot('is_accept', 1);
    },
])
->where(['user_id' => $user->id ?? null, 'status' => 1])
->get();

            return response()->json(['status' => 'success', 'data' => ['user' => $user ?? null, 'events' => $events]]);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json([
                'status' => 'error',
                'message' => 'Something went wrong. ',
            ]);
        }
    }
    public function filter(Request $request)
    {
        $sort = $request->input('sort', 'asc');
        try {
            if (!in_array($sort, ['asc', 'desc'])) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Invalid sort order. Use "asc" or "desc".'
                ], 400);
            }
            $user = auth()->user();
            $currentDate = Carbon::now();
            // dd($currentDate);
            // ->where('user_id', $user->id ?? null)
            // $events = Event::with('imgs', 'city')
            //     ->where('status', 1)
            //     ->where('event_end_date_time', '>=', $currentDate)
            //     ->orderBy('event_start_date_time', $sort)
            //     ->get();
            $events = Event::with([
        'imgs',
        'city',
        'user',
        'users' => function ($q) {
            $q->withPivot(['is_like','is_accept','team_number']);
                },
                // Relación ya filtrada para el contador correcto
                'approvedUsers',
            ])
    ->where('status', 1)
    ->where('event_end_date_time', '>=', $currentDate)
    ->where('location_id', $user->location_id)
    ->orderBy('event_start_date_time', $sort)
    ->get();

            return response()->json([
                'status' => 'success',
                'data' => [
                    'user' => $user ?? null,
                    'events' => $events
                ]
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Something went wrong: ' . $th->getMessage()
            ], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
   public function store(Request $request)
{
    $user = auth()->user();

    if (!$user) {
        return response()->json([
            'status' => 'error',
            'message' => ['auth' => ['You must be logged in to create a plan.']]
        ], 401);
    }

    $maxActiveEvents = 6;

    // ✅ EXCEPCIONES para josenav97@gmail.com y angosmartinezpilar@gmail.com
    $exemptEmails = ['josenav97@gmail.com', 'angosmartinezpilar@gmail.com', 'marangurendlg@gmail.com'];

    if (!in_array($user->email, $exemptEmails)) {
        // Eventos cuya hora de fin +2h es mayor que ahora (=> siguen vigentes)
        $activeEvents = Event::where('user_id', $user->id)
            ->where('status', 1)
            ->whereRaw("DATE_ADD(event_end_date_time, INTERVAL 2 HOUR) > ?", [Carbon::now()])
            ->count();

        if ($activeEvents >= $maxActiveEvents) {
            return response()->json([
                'status' => 'error',
                'message' => ['max_active_events' => ['You have too many active plans. Wait until some finish before creating more.']]
            ], 422);
        }
    }

    $minPeople = 3;
    if (in_array($user->email, ['josenav97@gmail.com', 'angosmartinezpilar@gmail.com', 'marangurendlg@gmail.com'])) {
        $minPeople = 1;
    }

    // ⬇️ max_people pasa a nullable (lo forzaremos solo si NO es por equipos)
    $validator = Validator::make(
        $request->all(),
        [
            'title' => 'required|string|max:40|regex:/^[a-zA-Z0-9\sáéíóúÁÉÍÓÚñÑ.,!?¿()\-:;]+$/',
            'event_start_date_time' => 'required|date',
            'event_end_date_time' => 'required|date',
            'latitude' => 'required|string',
            'longitude' => 'required|string',
            'description' => 'required|string|max:590',
            'age' => [
                'required',
                'regex:/^([1][6-9]|[2-9][0-9])(-([1][6-9]|[2-9][0-9]))?$/'
            ],
            'price' => ['nullable', 'regex:/^\d{1,4}([\-−]\d{1,4})?$/'],
            'where' => 'required|string|min:3|max:35',

             // 🔸 Equipos
        // ✅ LEGACY-FRIENDLY: si no llega, NO falla — se tratará como "sin equipos" donde pone sometimes poner required  (cuando actualice)
            'is_team_event' => ['sometimes','boolean'],
            'num_teams'     => ['required_if:is_team_event,1','nullable','integer','in:2,3,4'],
            'team_size'     => ['required_if:is_team_event,1','nullable','integer','min:1','max:11'],


            // ⬇️ Pasa a nullable (si NO es por equipos luego lo exigimos)
            'max_people' => ['nullable', 'integer', "min:$minPeople"],
        ],
        [
            'title.required' => 'Please add a title for your activity.',
            'title.regex' => 'The title may only contain letters, numbers, and spaces.',
            'title.unique' => 'This title is already in use. Try something different!',
            'event_start_date_time.required' => 'Please choose a start date and time.',
            'event_end_date_time.required' => 'Please set when the activity will end.',
            'event_end_date_time.after_or_equal' => 'End date must be after the start date.',
            'description.required' => 'Please describe your plan.',
            'age.required'                  => 'Please enter your age or a range (e.g. 25 or 25-28).',
            'age.regex'                     => 'Enter a number between 16–99 or a range like 16-28 (no other characters).',
            'price.required' => 'Let people know the price (Put 0 if FREE).',
            'price.numeric' => 'The price must be a number.',
            'where.required' => 'Please specify where the activity takes place.',
            // Los mensajes de max_people los mantenemos genéricos
        ]
    );

    $validatorImg = Validator::make($request->all(), [
        'images' => 'required|array|min:1|max:4',
        'images.*' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
    ], [
        'images.required' => 'Please upload at least one image.',
        'images.min' => 'At least one image is required.',
        'images.*.required' => 'Each image must be valid.',
        'images.*.image' => 'Each file must be an image.',
        'images.*.mimes' => 'Images must be jpeg, png, jpg, gif or webp.',
        'images.*.max' => 'Each image must be under 5MB.',
    ]);

    $start = Carbon::parse($request->input('event_start_date_time'));
    $end = Carbon::parse($request->input('event_end_date_time'));

    if ($end->lt($start)) {
        return response()->json([
            'status' => 'error',
            'message' => ['event_end_date_time' => ['End date must be after the start date.']]
        ], 422);
    }

    // 🔒 Solapes con eventos propios (tu lógica tal cual)
    $overlappingEvents = Event::where('user_id', $user->id)
        ->where('status', 1)
        ->where(function ($query) use ($start, $end) {
            $query->where(function ($q) use ($start, $end) {
                $q->where('event_start_date_time', '<', $end)
                    ->where('event_end_date_time', '>', $start);
            });
        })
        ->get();

    foreach ($overlappingEvents as $existingEvent) {
        $existingStart = Carbon::parse($existingEvent->event_start_date_time);
        $existingEnd = Carbon::parse($existingEvent->event_end_date_time);

        $overlapStart = $start->max($existingStart);
        $overlapEnd = $end->min($existingEnd);
        $overlapDuration = $overlapEnd->diffInMinutes($overlapStart);

        if ($overlapDuration <= 0) continue;

        $existingDuration = $existingEnd->diffInMinutes($existingStart);
        $newDuration = $end->diffInMinutes($start);
        $overlapPercentageNew = ($overlapDuration / max($newDuration, 1)) * 100;
        $overlapPercentageExisting = ($overlapDuration / max($existingDuration, 1)) * 100;

        $shortestDuration = min($newDuration, $existingDuration);

        if ($shortestDuration <= 240) {
            $allowedOverlap = 30;
        } elseif ($shortestDuration <= 360) {
            $allowedOverlap = 50;
        } elseif ($shortestDuration <= 480) {
            $allowedOverlap = 70;
        } elseif ($shortestDuration <= 600) {
            $allowedOverlap = 80;
        } else {
            $allowedOverlap = 90;
        }

        if ($overlapPercentageNew > $allowedOverlap || $overlapPercentageExisting > $allowedOverlap) {
            return response()->json([
                'status' => 'error',
                'message' => ['overlap' => ['You already have a plan that overlaps significantly with this one.']]
            ], 422);
        }
    }

    // 🔒 Solapes con eventos donde el user ya está unido (tu lógica tal cual)
    $joinedEventIds = Action::where('user_id', $user->id)
        ->where('is_accept', 1)
        ->pluck('event_id');

    $overlappingJoinedEvents = Event::whereIn('id', $joinedEventIds)
        ->where('status', 1)
        ->where(function ($query) use ($start, $end) {
            $query->where(function ($q) use ($start, $end) {
                $q->where('event_start_date_time', '<', $end)
                    ->where('event_end_date_time', '>', $start);
            });
        })
        ->get();

    foreach ($overlappingJoinedEvents as $joinedEvent) {
        $existingStart = Carbon::parse($joinedEvent->event_start_date_time);
        $existingEnd = Carbon::parse($joinedEvent->event_end_date_time);

        $overlapStart = $start->max($existingStart);
        $overlapEnd = $end->min($existingEnd);
        $overlapDuration = $overlapEnd->diffInMinutes($overlapStart);

        if ($overlapDuration <= 0) continue;

        $existingDuration = $existingEnd->diffInMinutes($existingStart);
        $newDuration = $end->diffInMinutes($start);
        $overlapPercentageNew = ($overlapDuration / max($newDuration, 1)) * 100;
        $overlapPercentageExisting = ($overlapDuration / max($existingDuration, 1)) * 100;

        $shortestDuration = min($newDuration, $existingDuration);

        if ($shortestDuration <= 240) {
            $allowedOverlap = 30;
        } elseif ($shortestDuration <= 360) {
            $allowedOverlap = 50;
        } elseif ($shortestDuration <= 480) {
            $allowedOverlap = 70;
        } elseif ($shortestDuration <= 600) {
            $allowedOverlap = 80;
        } else {
            $allowedOverlap = 90;
        }

        if ($overlapPercentageNew > $allowedOverlap || $overlapPercentageExisting > $allowedOverlap) {
            return response()->json([
                'status' => 'error',
                'message' => ['overlap' => ['You already have a plan that overlaps significantly with this one.']]
            ], 422);
        }
    }

    if ($validator->fails()) {
        return response()->json(['status' => 'error', 'message' => $validator->errors()], 422);
    }

    // 🔍 Comprobación previa de imágenes (tu debug)
    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $image) {
            \Log::info('🛠 Imagen recibida:', [
                'isInstanceOfUploadedFile' => $image instanceof \Illuminate\Http\UploadedFile,
                'mime' => $image->getMimeType(),
                'originalName' => $image->getClientOriginalName(),
                'size' => $image->getSize(),
                'isValid' => $image->isValid()
            ]);

            if (!$image instanceof \Illuminate\Http\UploadedFile || !$image->isValid()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'One of the uploaded images is invalid or could not be processed.'
                ], 422);
            }
        }
    }

    if ($validatorImg->fails()) {
        return response()->json(['status' => 'error', 'message' => $validatorImg->errors()], 422);
    }

    $event = $validator->validated();

    // 🔸 LÓGICA DE EQUIPOS (forzamos max_people si aplica)
    $isTeam = (bool) ($event['is_team_event'] ?? false);
    $event['is_team_event'] = $isTeam ? 1 : 0;
    if ($isTeam) {
        if (empty($event['num_teams']) || empty($event['team_size'])) {
            return response()->json([
                'status' => 'error',
                'message' => ['teams' => ['num_teams and team_size are required when is_team_event is true']]
            ], 422);
        }
        $event['max_people'] = (int)$event['num_teams'] * (int)$event['team_size'];
    } else {
        // Si no es por equipos, max_people es obligatorio aquí
        if (empty($event['max_people'])) {
            return response()->json([
                'status' => 'error',
                'message' => ['max_people' => ['How many people can join? Please select Max people.']]
            ], 422);
        }
        // Limpieza por seguridad
        $event['num_teams'] = null;
        $event['team_size'] = null;
    }

    // Sanitización extra conservando tu lógica
    $event['title'] = strip_tags($event['title']);
    $event['description'] = strip_tags($event['description']);
    $event['where'] = strip_tags($event['where']);
    $event['sent_at'] = Carbon::now();
    $event['current_loc'] = json_encode(['latitude' => $event['latitude'] ?? null, 'longitude' => $event['longitude'] ?? null]);
    $event['status'] = 1;
    $event['location_id'] = $user->location_id;
    $event['user_id'] = $user->id;

    // 🔍 Vision check (sin cambios)
    foreach ($request->file('images') as $image) {
        $tempPath = $image->store('temp', 'public');
        \Log::info('🖼 Temp path: ' . storage_path("app/public/{$tempPath}"));
        \Log::info('🖼 File exists: ' . (file_exists(storage_path("app/public/{$tempPath}")) ? 'yes' : 'no'));

        $response = Http::attach(
            'image',
            fopen(storage_path("app/public/{$tempPath}"), 'r'),
            'event_img.jpg'
        )->post('https://vision.activit.me/index.php');

        \Illuminate\Support\Facades\Storage::disk('public')->delete($tempPath);

        if (!$response->ok()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Image validation failed. Please try again.'
            ], 422);
        }

        $visionData = $response->json();
        foreach (['adult', 'violence', 'racy', 'medical', 'spoof'] as $key) {
            if (($visionData[$key] ?? 0) >= 4) {
                return response()->json([
                    'status' => 'error',
                    'message' => '🚫 One or more images were rejected for inappropriate content. Please choose different photos.'
                ], 422);
            }
        }
    }

    $event = Event::create($event);

    // 🔵 Creador entra automáticamente (mantengo tu lógica: like + accept = 1)
    if (!empty($event)) {
        $action = new Action();
        $action->user_id = $user->id;
        $action->event_id = $event->id;
        $action->is_like = 1;
        $action->is_accept = 1;
        $action->sent_at = Carbon::now();
        // Si quieres que el creador NO ocupe plaza de equipo, deja team_number = null:
        // $action->team_number = null;
        $action->save();
    }

    // Guardado de imágenes (tu lógica intacta)
    $imgs = $validatorImg->validated();

    foreach ($imgs['images'] ?? [] as $image) {
        $tempPath = $image->store('temp', 'public');

        $response = Http::attach(
            'image',
            fopen(storage_path("app/public/{$tempPath}"), 'r'),
            'event_img.jpg'
        )->post('https://vision.activit.me/index.php');

        \Illuminate\Support\Facades\Storage::disk('public')->delete($tempPath);

        if (!$response->ok()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Image validation failed. Please try again.'
            ], 422);
        }

        $data = $response->json();
        $unsafe = false;
        $reason = [];

        foreach (['adult', 'violence', 'racy', 'medical', 'spoof'] as $key) {
            if (($data[$key] ?? 0) >= 4) {
                $unsafe = true;
                $reason[] = ucfirst($key);
            }
        }

        if ($unsafe) {
            return response()->json([
                'status' => 'error',
                'message' => '🚫 One or more images were rejected for inappropriate content: ' . implode(', ', $reason)
            ], 422);
        }

        $galimage['name'] = 'event-' . uniqid() . '.webp';
        $directoryPath = public_path('event/img');

        if (!file_exists($directoryPath)) {
            mkdir($directoryPath, 0755, true);
        }

        $propertyimage = Image::make($image);
        $propertyimage->encode('webp', 80)->save($directoryPath . '/' . $galimage['name']);
        $imagePath = 'event/img/' . $galimage['name'];

        EventImg::create([
            'event_id' => $event->id,
            'user_id' => $event->user_id,
            'image_path' => $imagePath,
        ]);
    }

    $event = Event::whereId($event->id)->with('imgs')->first();
    return response()->json(['status' => 'success', 'message' => '🟢 “Activity created!”', 'data' => $event], 201);
}


    public function show(string $id)
{
    try {
        $event = Event::whereId($id)
            ->where('status', 1)
            ->with([
                'imgs',
                'city',
                'user',
                // 🔽 usuarios aprobados (like + accept)
                'users' => function ($q) {
                    $q->wherePivot('is_like', 1)
                      ->wherePivot('is_accept', 1);
                },
                'carpools.driver',
                'carpools.passengers.user'
            ])
            ->first();

        if (is_null($event)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Event not found.',
            ]);
        }

        return response()->json(['status' => 'success', 'data' => $event], 200);
    } catch (\Throwable $th) {
        return response()->json([
            'status' => 'error',
            'message' => 'Something went wrong. ',
        ]);
    }
}


    /**
     * Show the form for editing the specified resource.
     */

    public function edit(string $id)
    {
        //
        return false;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
{
    $realData = [];
    $user = auth()->user();
    $event = Event::whereId($id)->where('status', 1)->first();
    if (is_null($event)) {
        return response()->json([
            'status' => 'error',
            'message' => 'Event not found.',
        ]);
    }
    
    $existingEvent = Event::where('user_id', $user->id)
        ->where('title', $request->input('title'))
        ->where('id', '!=', $id)
        ->first();

    if ($existingEvent) {
        return response()->json([
            'status' => 'error',
            'message' => ['title' => ['You already have another event with this title. Please choose a different name.']]
        ], 422);
    }
    
    $minPeople = 3;
    if (in_array($user->email, ['josenav97@gmail.com', 'angosmartinezpilar@gmail.com', 'marangurendlg@gmail.com'])) {
        $minPeople = 1;
    }

    // ⬇️ max_people pasa a nullable (según is_team_event)
    $validator = Validator::make($request->all(), [
        'title' => 'required|string|max:40|regex:/^[a-zA-Z0-9\sáéíóúÁÉÍÓÚñÑ.,!?¿()\-:;]+$/',
        'event_start_date_time' => 'nullable|date',
        'event_end_date_time' => 'nullable|date',
        'latitude' => 'nullable|string',
        'longitude' => 'nullable|string',
        'description' => 'nullable|string|max:590',
        'age' => [
            'required',
            'regex:/^([1][6-9]|[2-9][0-9])(-([1][6-9]|[2-9][0-9]))?$/'
        ],
        'price' => ['nullable', 'regex:/^\d{1,4}([\-−]\d{1,4})?$/'],
        'old_image.*' => 'nullable|string',
        'where' => 'required|string|min:3|max:35',

         // 🔸 Equipos (en update usas sometimes)
    'is_team_event' => ['sometimes','boolean'],
    'num_teams'     => ['nullable','integer','in:2,3,4'],
    'team_size'     => ['nullable','integer','min:1','max:11'],


        // ⬇️ ahora nullable (si NO es por equipos, lo exigimos luego)
        'max_people'    => ['nullable', 'integer', "min:$minPeople"],
    ],
    [
        'title.required' => 'Please add a title for your activity.',
        'title.regex' => 'The title may only contain letters, numbers, and spaces.',
        'event_start_date_time.required' => 'Please choose a start date and time.',
        'event_end_date_time.required' => 'Please set when the activity will end.',
        'event_end_date_time.after_or_equal' => 'End date must be after the start date.',
        'description.required' => 'Tell others what this activity is about!',
        'age.required' => 'Please enter your age.',
        'age.min' => 'You must be at least 18 years old to create an activity.',
        'age.max' => 'Age must be under 9999.',
        'price.required' => 'Let people know the price (even if it’s free).',
        'price.numeric' => 'The price must be a number.',
        'where.required' => 'Please specify where the activity takes place.',
    ]);

    if ($request->filled('event_start_date_time') && $request->filled('event_end_date_time')) {
        $start = Carbon::parse($request->input('event_start_date_time'));
        $end = Carbon::parse($request->input('event_end_date_time'));

        if ($end->lt($start)) {
            return response()->json([
                'status' => 'error',
                'message' => ['event_end_date_time' => ['End date and time must be after the start date and time.']]
            ], 422);
        }
    }

    if ($validator->fails()) {
        return response()->json(['status' => 'error', 'message' => $validator->errors()], 422);
    }

    $data = $validator->validated();

    if (!empty($data['title']))        $data['title'] = strip_tags($data['title']);
    if (!empty($data['description']))  $data['description'] = strip_tags($data['description']);
    if (!empty($data['where']))        $data['where'] = strip_tags($data['where']);

    $data['sent_at'] = Carbon::now();

    if (!empty($data['latitude']) && !empty($data['longitude'])) {
        $data['current_loc'] = json_encode([
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude']
        ]);
    }

    $data['location_id'] = $user->location_id;
    $data['user_id'] = $user->id;

   // 🔸 LÓGICA DE EQUIPOS (con redistribución si reduces)
$isTeam = array_key_exists('is_team_event', $data) ? (bool)$data['is_team_event'] : $event->is_team_event;

if ($isTeam) {
    $newNumTeams = (int)($data['num_teams'] ?? $event->num_teams);
    $newTeamSize = (int)($data['team_size'] ?? $event->team_size);

    if (!$newNumTeams || !$newTeamSize) {
        return response()->json([
            'status' => 'error',
            'message' => ['teams' => ['num_teams and team_size are required when is_team_event is true']]
        ], 422);
    }
    if ($newTeamSize > 11) {
        return response()->json([
            'status' => 'error',
            'message' => ['team_size' => ['Team size cannot be greater than 11.']]
        ], 422);
    }

    // aceptados (like+accept)
    $acceptedUsers = Action::where([
        'event_id'  => $event->id,
        'is_like'   => 1,
        'is_accept' => 1,
    ])->orderByRaw('CASE WHEN team_number IS NULL THEN 1 ELSE 0 END')
      ->get(['id','user_id','team_number']);

    $totalAccepted = $acceptedUsers->count();
    $newMax = $newNumTeams * $newTeamSize;

    if ($totalAccepted > $newMax) {
        return response()->json([
            'status'  => 'error',
            'message' => "Redistribution impossible: {$totalAccepted} participants do not fit into {$newNumTeams} teams of {$newTeamSize} (capacity {$newMax})."
        ], 422);
    }

    // round-robin
    $targetLoads = array_fill(1, $newNumTeams, 0);
    $assignments = [];
    $teamPointer = 1;

    foreach ($acceptedUsers as $act) {
        $attempts = 0;
        while ($attempts < $newNumTeams && $targetLoads[$teamPointer] >= $newTeamSize) {
            $teamPointer = ($teamPointer % $newNumTeams) + 1;
            $attempts++;
        }
        if ($attempts >= $newNumTeams && $targetLoads[$teamPointer] >= $newTeamSize) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Unexpected error while redistributing teams.'
            ], 422);
        }
        $assignments[$act->id] = $teamPointer;
        $targetLoads[$teamPointer]++;
        $teamPointer = ($teamPointer % $newNumTeams) + 1;
    }

    DB::transaction(function () use ($event, $data, $newNumTeams, $newTeamSize, $assignments) {
    $payload = array_filter([
        'is_team_event'          => true,
        'num_teams'              => $newNumTeams,
        'team_size'              => $newTeamSize,
        'max_people'             => $newNumTeams * $newTeamSize,

        // 👇 también aplica otros campos si venían en la request
        'title'                  => $data['title'] ?? null,
        'description'            => $data['description'] ?? null,
        'where'                  => $data['where'] ?? null,
        'price'                  => $data['price'] ?? null,
        'age'                    => $data['age'] ?? null,
        'event_start_date_time'  => $data['event_start_date_time'] ?? null,
        'event_end_date_time'    => $data['event_end_date_time'] ?? null,
        'current_loc'            => $data['current_loc'] ?? null,
        'location_id'            => $data['location_id'] ?? null,
        'sent_at'                => $data['sent_at'] ?? null,
        'user_id'                => $data['user_id'] ?? null,
    ], fn($v) => !is_null($v));

    $event->update($payload);

    // Reasignaciones de equipos
    if (!empty($assignments)) {
        $actionsToUpdate = Action::whereIn('id', array_keys($assignments))
                                 ->get(['id','team_number']);
        foreach ($actionsToUpdate as $a) {
            $newTeam = $assignments[$a->id];
            if ($a->team_number !== $newTeam) {
                Action::where('id', $a->id)->update(['team_number' => $newTeam]);
            }
        }
    }
});


} else {
    // 🔸 modo sin equipos
    $newMax = (int)($data['max_people'] ?? $event->max_people);

    $totalAccepted = Action::where([
        'event_id'  => $event->id,
        'is_like'   => 1,
        'is_accept' => 1,
    ])->count();

    if ($newMax < $totalAccepted) {
        return response()->json([
            'status'  => 'error',
            'message' => "There are already {$totalAccepted} participants. New capacity ({$newMax}) cannot be lower than accepted."
        ], 422);
    }

    // Si además quieres permitir actualizar otros campos (title, where, etc), compón un payload único:
    $payload = array_filter([
        'is_team_event' => false,
        'num_teams'     => null,
        'team_size'     => null,
        'max_people'    => $newMax,

        // opcionales desde $data si vinieron en la petición:
        'title' => $data['title'] ?? null,
        'description' => $data['description'] ?? null,
        'where' => $data['where'] ?? null,
        'price' => $data['price'] ?? null,
        'age' => $data['age'] ?? null,
        'event_start_date_time' => $data['event_start_date_time'] ?? null,
        'event_end_date_time'   => $data['event_end_date_time'] ?? null,
        'current_loc' => $data['current_loc'] ?? null,
        'location_id' => $data['location_id'] ?? null,
    ], fn($v) => !is_null($v));

    $event->update($payload);
}

// ⬇️ A PARTIR DE AQUÍ va tu bloque de imágenes SIN llamar de nuevo a $event->update(...)


    // 🔽 Bloque de imágenes deshabilitado temporalmente
try {
    return response()->json([
        'status'  => 'success',
        'message' => 'La actualización de imágenes está temporalmente deshabilitada. Se mantienen las fotos originales del plan.',
        'data'    => Event::whereId($id)->with('imgs')->first()
    ], 200);

} catch (\Throwable $th) {
    return response()->json([
        'status'  => 'error',
        'message' => 'Algo salió mal al actualizar el evento (bloque de imágenes).'
    ], 500);
}

    // 🔽 Tu bloque de images y respuesta se mantiene igual:
    
    // 🔽 Bloque de imágenes deshabilitado temporalmente
try {
    return response()->json([
        'status'  => 'success',
        'message' => 'La actualización de imágenes está temporalmente deshabilitada. Se mantienen las fotos originales del plan.',
        'data'    => Event::whereId($id)->with('imgs')->first()
    ], 200);

} catch (\Throwable $th) {
    return response()->json([
        'status'  => 'error',
        'message' => 'Algo salió mal al actualizar el evento (bloque de imágenes).'
    ], 500);
}
}

   /* try {
        $eventImgList = EventImg::where(['event_id' => $id, 'user_id' => auth()->user()->id])->get();

        foreach ($eventImgList as $deleteImg) {
            if (!in_array($deleteImg->image_path, $data['old_image'] ?? [])) {
                $absoluteImagePath = public_path($deleteImg->image_path);
                if (file_exists($absoluteImagePath)) {
                    unlink($absoluteImagePath);
                }
                $deleteImg->delete();
            }
        }

        $validatorImg = Validator::make($request->all(), [
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:5012',
        ]);
        if ($validatorImg->fails()) {
            return response()->json(['status' => 'error', 'message' => $validatorImg->errors()], 422);
        }
        $imgs = $validatorImg->validated();

        // Vision check si hay nuevas imágenes
        if (isset($imgs['images'])) {
            foreach ($imgs['images'] as $image) {
                $tempPath = $image->store('temp', 'public');

                $response = Http::attach(
                    'image',
                    fopen(storage_path("app/public/{$tempPath}"), 'r'),
                    'event_img.jpg'
                )->post('https://vision.activit.me/index.php');

                \Illuminate\Support\Facades\Storage::disk('public')->delete($tempPath);

                if (!$response->ok()) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Image validation failed. Please try again.'
                    ], 422);
                }

                $dataV = $response->json();
                $unsafe = false;

                foreach (['adult', 'violence', 'racy', 'medical', 'spoof'] as $key) {
                    if (($dataV[$key] ?? 0) >= 4) {
                        $unsafe = true;
                    }
                }

                if ($unsafe) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Change the image '
                    ], 422);
                }
            }
        }

        if (isset($imgs['images'])) {
            foreach ($imgs['images'] as $image) {
                $galimage['name'] = 'event-' . uniqid() . '.webp';

                $galimage['size'] = $image->getSize();
                $directoryPath = public_path('event/img');

                if (!file_exists($directoryPath)) {
                    mkdir($directoryPath, 0755, true);
                }

                $propertyimage = Image::make($image);
                $propertyimage->encode('webp', 80)->save($directoryPath . '/' . $galimage['name']);
                $imagePath = 'event/img/' . $galimage['name'];

                EventImg::create([
                    'event_id' => $event->id,
                    'user_id' => $event->user_id,
                    'image_path' => $imagePath,
                ]);
            }
        }

        $event = Event::whereId($id)->with('imgs')->first();
        return response()->json(['status' => 'success', 'message' => 'Event updated successfully', 'data' => $event], 200);

    } catch (\Throwable $th) {
        return response()->json([
            'status' => 'error',
            'message' => 'Something went wrong.',
        ]);
    }
}


// $imgs = $validatorImg->validated();
// foreach ($imgs['images'] ?? [] as $k => $img) {

//     // Generate a unique name for the file
//     $imgName = uniqid() . '_' . $img->getClientOriginalName();

//     // Move the file to the public directory
//     $img->move(public_path('event/' . $id . 'imgs'), $imgName);

//     // Update the file path in the database or wherever necessary
//     $img = 'event/' . $id . '/imgs/' . $imgName;

//     $eventImg = new EventImg();
//     $eventImg->event_id = $id;
//     $eventImg->user_id = $user->id;
//     $eventImg->image_path = $img;
//     $eventImg->save();
// }



    

    /**
     * Remove the specified resource from storage.
     */
     

    public function destroy(string $id)
    {
        $event = Event::with('imgs')->where('status', 1)->whereId($id)->first();
        // dd($event);
        if (is_null($event)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Event not found.',
            ]);
        }
        $userlist = Action::where('user_id', Auth::user()->id)->where('event_id', $id)->first();
        if (is_null($userlist)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Event not accept user.',
            ]);
        }
        $userlist->is_like = 0;
        $userlist->is_accept = 0;
        $userlist->save();
        foreach ($event->imgs as $img) {
            // Get the absolute path to the image
            $absoluteImagePath = public_path($img->image_path);

            // Check if the file exists and delete it
            if (file_exists($absoluteImagePath)) {
                unlink($absoluteImagePath);
            }
        }

        $event->status = 0;
        $event->save();
        return response()->json([
            'status' => 'success',
            'message' => 'Event deleted successfuly.',
        ]);
    }

    public function d_img(string $id)
    {

        $e_img = EventImg::whereId($id)->first();
        if (is_null($e_img)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Event Image not found.',
            ]);
        }
        $imagePath = public_path($e_img->image_path);
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
        $e_img->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Event image deleted successfully.',
        ]);
    }



    // public function d_img(string $id)
    // {
    //     // dd($id);
    //     $e_img = EventImg::where('event_id', $id)->get();
    //     // $sql = $e_img;
    //     // dd($e_img);
    //     if (is_null($e_img)) {
    //         return response()->json([
    //             'status' => 'error',
    //             'message' => 'Event Image not found.',
    //         ]);
    //     }
    //     if (isset($e_img)) {
    //         foreach ($e_img as $img) {
    //             if (Storage::disk('public')->exists($img->image_path)) {
    //                 Storage::disk('public')->delete($img->image_path);
    //             }
    //         }
    //     }
    //     $e_img->delete();
    //     return response()->json([
    //         'status' => 'success',
    //         'message' => 'Event image deleted successfuly.',
    //     ]);
    // }

    public function s_img(Request $request, string $id)
    {
        $event = Event::whereId($id)->where('status', 1)->first();
        // dd($event);
        $user = auth()->user();
        if (is_null($event)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Event not found.',
            ]);
        }
        $validator = Validator::make($request->all(), [
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048', // Assuming you're allowing image uploads
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $validator->errors()], 422);
        }
        $imgs = $request->file('image');

        // dd($imgs);
        // foreach ($imgs['images'] ?? [] as $k => $img) {

        //     // Generate a unique name for the file
        //     $imgName = uniqid() . '_' . $img->getClientOriginalName();

        //     // Move the file to the public directory
        //     $img->move(public_path('event/' . $id . '/imgs'), $imgName);

        //     // Update the file path in the database or wherever necessary
        //     $img = 'event/' . $id . '/imgs/' . $imgName;

        //     $eventImg = new EventImg();
        //     $eventImg->event_id = $id;
        //     $eventImg->user_id = $user->id;
        //     $eventImg->image_path = $img;
        //     $eventImg->save();
        // }
foreach ($imgs as $image) {
    $galimage['name'] = 'event-' . uniqid() . '.webp';

    $galimage['size'] = $image->getSize();

    $directoryPath = public_path('event/img');
    if (!file_exists($directoryPath)) {
        mkdir($directoryPath, 0755, true);
    }

    $propertyimage = Image::make($image);
   $propertyimage->encode('webp', 80)->save($directoryPath . '/' . $galimage['name']);


    $imagePath = 'event/img/' . $galimage['name'];
    $eventImg = new EventImg();
    $eventImg->event_id = $id;
    $eventImg->user_id = $user->id;
    $eventImg->image_path = $imagePath;
    $eventImg->save();
}

$event = Event::whereId($id)->with('imgs')->first();
return response()->json(['status' => 'success', 'message' => 'Image uploaded successfully', 'data' => $event], 201);
}


}

