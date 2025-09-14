<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\EventImg;
use App\Models\User;
use App\Models\City;
use App\Models\Message;
use App\Models\EventAiProposal;
use Intervention\Image\Facades\Image;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use File;
use Illuminate\Support\Facades\Storage;


class SuperEventController extends Controller
{
    //

    public function index()
    {
        $events = Event::paginate(10);
        return view('admin.events.index', compact('events'));
    }
public function bulkDelete(Request $request)
{
    if (!$request->has('event_ids')) {
        return redirect()->back()->with('error', 'No events selected for deletion.');
    }

    $eventIds = $request->input('event_ids');
    
    Event::whereIn('id', $eventIds)->delete();

    return redirect()->back()->with('success', 'Selected events deleted successfully.');
}

    public function viewchat(Request $request)
    {
        // Asegurar que chat_user es un array válido
        $chatUsers = is_array($request->chat_user) ? $request->chat_user : [];

        $messages = Message::where('event_id', $request->event_id)
            ->where(function ($query) use ($chatUsers) {
                if (!empty($chatUsers)) {
                    $query->whereIn('receiver_id', $chatUsers)
                          ->orWhereIn('sender_id', $chatUsers);
                }
            })->get();

        return view('admin.events.viewchat', compact('messages'));
    }


    public function store(Request $request)
    {

        // Validate the request data
        $request->validate([
            'title' => 'required|string|max:40|regex:/^[a-zA-Z0-9\sáéíóúÁÉÍÓÚñÑ.,!?¿()\-:;]+$/',
            'event_start_date_time' => 'required|date',
            'event_end_date_time' => 'required|date|after_or_equal:start_date_time',
            'location_id' => 'nullable|integer',
            'location' => 'nullable|string',
            'user_id' => 'required|exists:users,id',
            'status' => 'required|in:0,1',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'age' => [
  'nullable',
  'regex:/^([1-9][6-9]|[2-9][0-9])(-([1-9][6-9]|[2-9][0-9]))?$/',
],
            'price' => [
  'nullable',
  'regex:/^\d{1,4}(-\d{1,4})?$/',
],

           'where' => 'required|string|min:3|max:40',

            'max_people' => 'required'
        ],
        [
                'title.required' => 'Please add a title for your activity.',
        'title.regex' => 'The title may only contain letters, numbers, and spaces.',
        'title.unique' => 'This title is already in use. Try something different!',

        'event_start_date_time.required' => 'Please choose a start date and time.',
        'event_end_date_time.required' => 'Please set when the activity will end.',
        'event_end_date_time.after_or_equal' => 'End date must be after the start date.',

        'description.required' => 'Tell others what this activity is about!',

        'age.required' => 'Please enter your age.',
        'age.min' => 'You must be at least 16 years old to create an activity.',
        'age.max' => 'Age must be under 9999.',


        'price.required' => 'Let people know the price (even if it’s free).',
        'price.numeric' => 'The price must be a number.',

        'where.required' => 'Please specify where the activity takes place.',

        'max_people.required' => 'How many people can join? Please specify.',
            ]
        );
        // dd(\\);
        // Create the event
        $event = Event::create([
            'title' => $request->input('title'),
            'event_start_date_time' => $request->input('event_start_date_time'),
            'event_end_date_time' => $request->input('event_end_date_time'),
            'location_id' => $request->input('location_id') ? $request->input('location_id') : '0',
            'user_id' => $request->input('user_id'),
            'current_loc' => 'null',
            'sent_at' => date('Y-m-d H:i:s'),
            'status' => $request->input('status'),
            'age' => $request->input('age') ? $request->input('age') : '',
            'price' => $request->input('price') ? $request->input('price') : '',
            'where' => $request->input('where') ? $request->input('where') : '',
            'max_people' =>  $request->input('max_people') ? $request->input('max_people') : ''
        ]);



        if ($request->hasFile('images')) {
            $images = $request->file('images');

            foreach ($images as $image) {


                // $galimage['name'] = 'event-' . uniqid() . '.' . $image->getClientOriginalExtension();
                // $imagePath = 'event/img/' . $galimage['name'];

                // // Store the image in the public directory
                // $image->move(public_path('event/img'), $galimage['name']);

                $directoryPath = '/home/u814418224/domains/activit.me/public_html/public/event/img';

if (!file_exists($directoryPath)) {
    mkdir($directoryPath, 0755, true);
}

$webpName = 'event-' . uniqid() . '.webp';
$webpFullPath = $directoryPath . '/' . $webpName;

// Convertir a .webp con calidad 80
Image::make($image)->encode('webp', 80)->save($webpFullPath);

$imagePath = 'event/img/' . $webpName;

EventImg::create([
    'event_id' => $event->id,
    'user_id' => $event->user_id,
    'image_path' => $imagePath,
]);

            }
        }
        // Redirect to a desired location with a success message
        return redirect()->route('super.admin.events.index')->with('success', 'Event created successfully.');
    }

public function create()
{
    $users = User::all();
    // $locations = City::all(); // Asegúrate de que 'City' es el nombre correcto del modelo
    $cities = City::all();
    return view('admin.events.create', compact('users', 'cities'));
}

    public function show(Event $event)
    {
        return view('admin.events.show', [
            'event' => $event
        ]);
    }

    public function edit(Event $event)
    {
        // Check Only Super Admin can update his own Profile
        $users = User::all();
        $cities = City::all();
        return view('admin.events.edit', [
            'event' => $event,
            'users' => $users,
            'cities' => $cities, 
        ]);
    }
   public function update(Request $request, $id)
{
    \Log::info("🟠 Entrando en update() con ID: $id");

    // Buscar evento
    $event = Event::findOrFail($id);
    \Log::info("✅ Evento encontrado: " . $event->title);

    // Validar datos
    $validated = $request->validate([
        'title' => 'required|string|max:40',
        'event_start_date_time' => 'required|date',
        'event_end_date_time' => 'required|date|after_or_equal:event_start_date_time',
        'location_id' => 'required|integer',
        'user_id' => 'required|exists:users,id',
        'status' => 'required|in:0,1',
        'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        'age' => [
            'nullable',
            'regex:/^([1-9][6-9]|[2-9][0-9])(-([1-9][6-9]|[2-9][0-9]))?$/',
        ],
        'price' => [
            'nullable',
            'regex:/^\d{1,4}(-\d{1,4})?$/',
        ],
        'where' => 'required|string|min:3|max:40',
        'max_people' => 'required'
    ]);

    \Log::info("📨 Datos validados correctamente", $validated);

    // Actualizar evento
    $event->update([
        'title' => $request->input('title'),
        'event_start_date_time' => $request->input('event_start_date_time'),
        'event_end_date_time' => $request->input('event_end_date_time'),
        'location_id' => $request->input('location_id'),
        'user_id' => $request->input('user_id'),
        'status' => $request->input('status'),
        'age' => $request->input('age') ? $request->input('age') : $event->age,
        'price' => $request->has('price') ? $request->input('price') : $event->price,
        'where' => $request->input('where') ? $request->input('where') : $event->where,
        'max_people' =>  $request->input('max_people') ? $request->input('max_people') : $event->max_people
    ]);

    \Log::info("✅ Evento actualizado correctamente.");

    // Imágenes nuevas
    if ($request->hasFile('images')) {
    $images = $request->file('images');

    foreach ($images as $image) {
        $directoryPath = '/home/u814418224/domains/activit.me/public_html/public/event/img';

        if (!file_exists($directoryPath)) {
            mkdir($directoryPath, 0755, true);
        }

        $webpName = 'event-' . uniqid() . '.webp';
        $webpFullPath = $directoryPath . '/' . $webpName;

        // Convertir y guardar en .webp
        \Image::make($image)->encode('webp', 80)->save($webpFullPath);

        $imagePath = 'event/img/' . $webpName;

        \App\Models\EventImg::create([
            'event_id' => $event->id,
            'user_id' => $event->user_id,
            'image_path' => $imagePath,
        ]);
    }
        \Log::info("✅ Imágenes guardadas correctamente.");
    }

    return redirect()->route('super.admin.events.index', $event->id)->with('success', 'Event updated successfully.');
}


    public function destroy(Event $event)
    {
        $event->delete();
        return redirect()->route('super.admin.events.index', $event->id)->with('success', 'Event deleted successfully.');
    }
    public function d_event_img($id)
    {
       $img = EventImg::findOrFail($id);
        $imagePath = '/home/u814418224/domains/activit.me/public_html/' . $img->image_path;
        if (file_exists($imagePath)) {
            unlink($imagePath); 
        }
        $img->delete();
    
        return redirect()->back()->withSuccess('Image deleted successfully.');
    }

public function aiProposals()
{
    dd('✅ El método aiProposals() se ejecuta correctamente');
}

public function approveProposal($id)
{
    $proposal = EventAiProposal::findOrFail($id);

    // ⚠️ Asegúrate de que tienes un usuario válido por defecto (puedes cambiar el ID si quieres)
    $defaultUserId = 538; // Activit.Creations o el usuario por defecto

    // Crear el evento real
    $event = Event::create([
        'title' => $proposal->title,
        'event_start_date_time' => $proposal->event_start_date_time,
        'event_end_date_time' => $proposal->event_end_date_time,
        'location_id' => $proposal->location_id,
        'description' => $proposal->description ?? '',
        'user_id' => $defaultUserId,
        'current_loc' => null,
        'sent_at' => now(),
        'status' => 1, // Activo
        'age' => $proposal->age,
        'price' => $proposal->price,
        'where' => $proposal->where,
        'max_people' => $proposal->max_people,
    ]);

    // Guardar imágenes si existen
    $images = json_decode($proposal->images_json, true);
if (json_last_error() === JSON_ERROR_NONE && is_array($images)) {
    foreach ($images as $imagePath) {
        EventImg::create([
            'event_id' => $event->id,
            'user_id' => $defaultUserId,
            'image_path' => $imagePath,
        ]);
    }
}


    // Opción A: marcar como aceptado
    $proposal->update(['status' => 'accepted']);

    // Opción B: eliminarlo si no quieres mantenerlo en la tabla IA
    // $proposal->delete();

    return redirect()->route('super.admin.events.aiproposals')
        ->with('success', 'Event proposal approved and added to events!');
}
public function acceptedProposals()
{
    $proposals = EventAiProposal::with('location')
        ->where('status', 'accepted')
        ->orderByDesc('created_at')
        ->get()
        ->groupBy('location.city'); // Agrupar por ciudad

    return view('admin.events.aiproposals-accepted', compact('proposals'));
}


    public function search(Request $request)
    {
        // Validate the request inputs
        $request->validate([
            'title' => 'nullable|string|max:255',
            'start_datetime' => 'nullable|date',
            'end_datetime' => 'nullable|date|after_or_equal:start_datetime',
            'location_id' => 'nullable|integer',
            'status' => 'nullable|in:0,1', // Assuming status can be one of these values
        ]);

        // Retrieve the input values
        $title = $request->input('title');
        $startDatetime = $request->input('start_datetime');
        $endDatetime = $request->input('end_datetime');
        $locationId = $request->input('location_id');
        $status = $request->input('status');

        // Build the query
        $query = Event::query();

        if ($title) {
            $query->where('title', 'like', '%' . $title . '%');
        }

        if ($startDatetime) {
            $query->where('event_start_date_time', '>=', $startDatetime);
        }

        if ($endDatetime) {
            $query->where('event_end_date_time', '<=', $endDatetime);
        }

        if ($locationId) {
            $query->where('location_id', $locationId);
        }

        if ($status) {
            $query->where('status', $status);
        }

        // Execute the query with pagination
        $events = $query->paginate(10); // Change 10 to the desired number of results per page
        $data = $request->all();
        $search = true;
        return view('admin.events.index', compact('events', 'search', 'data'));
    }
}
