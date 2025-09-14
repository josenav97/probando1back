<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EventItem;
use Illuminate\Support\Facades\Auth;

class EventItemController extends Controller
{
    // 🟡 Ver la lista de ítems de un evento
    public function index($eventId)
    {
        return response()->json([
            'data' => EventItem::where('event_id', $eventId)->with('takenBy')->get()
        ]);
    }

    // 🟢 Añadir un ítem nuevo
    public function store(Request $request, $eventId)
    {
        $request->validate([
            'name' => 'required|string|max:15',
        ]);

        $item = new EventItem();
        $item->event_id = $eventId;
        $item->name = $request->name;
        $item->created_by_user_id = Auth::id();
        $item->save();

        return response()->json(['message' => 'Item added', 'item' => $item], 201);
    }

    // ✅ Marcar que un usuario llevará un ítem (hacer tick)
    public function take($itemId)
    {
        $item = EventItem::findOrFail($itemId);

        if ($item->taken_by_user_id === Auth::id()) {
            $item->taken_by_user_id = null; // desmarcar
        } else {
            $item->taken_by_user_id = Auth::id(); // marcar
        }

        $item->save();

        return response()->json(['message' => 'Updated', 'item' => $item]);
    }
    public function update(Request $request, EventItem $item)
{
    $user = auth()->user();

    // Solo puede editar si lo creó él o es el creador del evento
    if ($item->created_by_user_id !== $user->id && $item->event->user_id !== $user->id) {
        return response()->json(['message' => 'Unauthorized'], 403);
    }

    $request->validate([
        'name' => 'required|string|max:15',
    ]);

    $item->name = $request->name;
    $item->save();

    return response()->json(['message' => 'Item updated', 'data' => $item]);
}


    // ❌ Eliminar ítem (solo si es el creador)
    public function destroy($itemId)
    {
        $item = EventItem::findOrFail($itemId);

        if ($item->created_by_user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $item->delete();

        return response()->json(['message' => 'Item deleted']);
    }
}
